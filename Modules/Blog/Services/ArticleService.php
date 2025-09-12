<?php

namespace Modules\Blog\Services;

use App\Core\Services\BaseService;
use Modules\Blog\Interfaces\ArticleRepositoryInterface;
use Modules\Blog\Interfaces\ArticleServiceInterface;

use Modules\Blog\Interfaces\ArticleCategoryServiceInterface;
use Modules\Blog\Interfaces\ArticleTagServiceInterface;
use Admin\User\Interfaces\UserServiceInterface;

use Illuminate\Support\Str;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver as GdDriver;

class ArticleService extends BaseService implements ArticleServiceInterface
{
    protected ArticleCategoryServiceInterface $categoryService;
    protected ArticleTagServiceInterface $tagService;
    protected UserServiceInterface $userService;
    public function __construct(
        ArticleRepositoryInterface $repository,
        ArticleCategoryServiceInterface $categoryService,
        ArticleTagServiceInterface $tagService,
        UserServiceInterface $userService
    ) {
        parent::__construct($repository);
        $this->categoryService = $categoryService;
        $this->tagService = $tagService;
        $this->userService = $userService;
    }

    /**
     * Hook sebelum menyimpan user baru
     */
    protected function beforeStore(array $data)
    {
        $data['user_id'] = auth()->user()->id;
        if(isset($data['published_at']) && $data['published_at']){
            $data['published_at'] = date('Y-m-d',strtotime($data['published_at']));
        }
        return $data;
    }

    /**
     * Hook sebelum update user
     */
    protected function beforeUpdate(array $data, $id)
    {
        if(isset($data['published_at']) && $data['published_at']){
            $data['published_at'] = date('Y-m-d',strtotime($data['published_at']));
        }
        return $data;
    }


    protected function afterStore($model, array $data)
    {
        $this->handleThumbnail($model, $data);
        // Handle categories
        if (isset($data['categories']) && is_array($data['categories'])) {
            $data['categories'] = $this->categoryService->all([['uuid','in',$data['categories']]])->pluck('id')->toArray();
            $model->categories()->sync($data['categories']);
        }

        // Handle tags
        if (isset($data['tags']) && is_array($data['tags'])) {
            $data['tags'] = $this->tagService->all([['uuid','in',$data['tags']]])->pluck('id')->toArray();
            $model->tags()->sync($data['tags']);
        }
    }

    protected function afterUpdate($model, array $data)
    {
        $this->handleThumbnail($model, $data);

       // Handle categories
        if (isset($data['categories']) && is_array($data['categories'])) {
            $data['categories'] = $this->categoryService->all([['uuid','in',$data['categories']]])->pluck('id')->toArray();
            $model->categories()->sync($data['categories']);
        }

        // Handle tags
        if (isset($data['tags']) && is_array($data['tags'])) {
            $data['tags'] = $this->tagService->all([['uuid','in',$data['tags']]])->pluck('id')->toArray();
            $model->tags()->sync($data['tags']);
        }
    }

    protected function handleThumbnail($model, array $data): void
    {
        if (empty($data['_thumbnail'])) {
            return;
        }

        $image = $data['_thumbnail']; // UploadedFile instance
        list($width, $height) = getimagesize($image->getRealPath());
        $extension = $image->getClientOriginalExtension();
        $slug = Str::slug($model->title ?? 'item');
        $websiteName = Str::slug(config('app.name'));
        $timestamp = time();

        $path = storage_path('app/public/thumbnails/'.$slug.'/');
        if (!is_dir($path)) {
            mkdir($path, 0755, true);
        }

        $filenameBase = "{$slug}-{$websiteName}-{$timestamp}";

        $sizes = [
            'large' => 100,
            'medium' => 70,
            'small' => 40,
        ];

        $savedFiles = [];

        $driver = new GdDriver();

        // Buat ImageManager instance
        $manager = new ImageManager($driver); // atau 'imagick' jika tersedia

        foreach ($sizes as $sizeName => $percent) {
            $resizedImage = $manager->read($image->getRealPath())
                ->resize($width * $percent / 100, null, function ($constraint) {
                    $constraint->aspectRatio();
                    $constraint->upsize();
                });

            $filename = "{$filenameBase}-{$sizeName}.{$extension}";
            $resizedImage->save($path . $filename, 90);

            $savedFiles[$sizeName] = 'thumbnails/'.$slug.'/' . $filename;
        }

        if(!is_null($model->thumbnail)){
            foreach($model->thumbnail as $image){
                if(\Storage::exists($image)){
                    \Storage::delete($image);
                }
            }
        }

        // Simpan ke model
        $model->update([
            'thumbnail' => $savedFiles
        ]);
    }

    public function getQueryDataTable()
    {
        $query = $this->repository->getQueryDataTable();
        return $query;
    }

    public function searchByName(array $filters = [])
    {
        foreach($filters as $key => $val){
            if (is_null($val) || $val === '') {
                continue; // skip kalau null/empty
            }
            switch($key){
                case'ids':
                    $filters = [['uuid', 'in', $filters[$key]]];
                    break;
                case'search':
                    $filters = [['title','like',"%{$val}%"]];
                    break;
                default:
                    $filters = [['title','is_null']];
                    break;
            }
        }

        return $this->repository->all($filters)
            ->map(fn($item) => [
                'id'   => $item->uuid,
                'text' => $item->title,
            ]);
    }

    public function findCategory(array $filters = [])
    {
        return $this->categoryService->searchByName($filters);
    }

    public function findTag(array $filters = [])
    {
        return $this->tagService->searchByName($filters);
    }

    public function articleWithAuthor(string|int $id)
    {
        $article = $this->find($id);
        $article->setRelation('author', $this->userService->findUserWithProfile($article->user_id));
        return $article;
    }
}
