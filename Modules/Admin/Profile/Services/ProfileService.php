<?php

namespace Admin\Profile\Services;

use App\Core\Services\BaseService;
use Admin\Profile\Interfaces\ProfileRepositoryInterface;
use Admin\Profile\Interfaces\ProfileServiceInterface;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class ProfileService extends BaseService implements ProfileServiceInterface
{
    public function __construct(ProfileRepositoryInterface $repository) {
        parent::__construct($repository);
    }

    /**
     * Hook sebelum menyimpan profile baru
     */
    protected function beforeStore(array $data)
    {
        return $data;
    }

    protected function afterStore($profile, array $data)
    {
        if (isset($data['photo']) && $data['photo'] instanceof \Illuminate\Http\UploadedFile) {
            $profile->addMedia($data['photo'])->toMediaCollection('profiles-photo');
        }
    }

    /**
     * Hook sebelum update profile
     */
    protected function beforeUpdate(array $data, $id)
    {
        return $data;
    }

    protected function afterUpdate($profile, array $data)
    {
        if (isset($data['photo']) && $data['photo'] instanceof \Illuminate\Http\UploadedFile) {
            $profile->clearMediaCollection('profiles-photo');
            $profile->addMedia($data['photo'])->toMediaCollection('profiles-photo');
        }
    }

    public function findProfileByUser(int $userId)
    {
        return $this->repository->findProfileByUser($userId);
    }

    public function updateProfileByUser(int|string $id, $data)
    {
        $data['user_id'] = $id;
        $profile = $this->findProfileByUser($id);
        if(!is_null($profile)){
            unset($data['user_id']);
            return $this->update($profile->id, $data);
        }else{
            return $this->create($data);
        }
    }
}
