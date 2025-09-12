<?php

namespace Modules\Blog\Entities\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Blog\Entities\Models\Article;

class ArticleView extends Model
{
    use HasFactory;

    public $timestamps = false; // kita pakai viewed_at, bukan created_at/updated_at

    protected $fillable = [
        'article_id',
        'ip_address',
        'user_agent',
        'referrer',
        'session_id',
        'extra',
        'viewed_at',
    ];

    protected $casts = [
        'extra' => 'array',
        'viewed_at' => 'datetime',
    ];

    public function article(): BelongsTo
    {
        return $this->belongsTo(Article::class);
    }
}
