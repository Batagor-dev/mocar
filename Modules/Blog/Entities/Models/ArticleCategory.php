<?php

namespace Modules\Blog\Entities\Models;

use App\Core\Models\BaseModel;
use App\Models\Traits\HasSlug;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Modules\Blog\Entities\Models\Article;

class ArticleCategory extends BaseModel
{
    use HasSlug;

    protected $fillable = ['title','description'];

    public function articles(): BelongsToMany
    {
        return $this->belongsToMany(Article::class, 'article_has_categories');
    }
}
