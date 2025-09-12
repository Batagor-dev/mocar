<?php

namespace Modules\Blog\Entities\Models;

use App\Core\Models\BaseModel;
use App\Models\Traits\HasSlug;
use Modules\Blog\Entities\Models\ArticleCategory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\Blog\Entities\Models\ArticleTag;
use Modules\Blog\Entities\Models\ArticleView;

class Article extends BaseModel
{
    use HasSlug;

    protected $fillable = [
        'title',
        'user_id',
        'summary',
        'content',
        'thumbnail',
        'status',
        'published_at'
    ];

    protected $casts = [
        'thumbnail' => 'array',
    ];

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(ArticleCategory::class, 'article_has_categories');
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(ArticleTag::class, 'article_has_tags');
    }

    public function views(): HasMany
    {
        return $this->hasMany(ArticleView::class);
    }
}
