<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Post extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'posts';
    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'content',
        'media',
        'stats',
        'tags',
    ];

    protected $casts = [
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function comments()
    {
        return $this->hasMany(Comment::class, 'post_id');
    }

    public function likes()
    {
        return $this->hasMany(Like::class, 'likeable_id')
                    ->where('likeable_type', self::class);
    }

    public function scopeWithCommentCount($query)
    {
        return $query->addSelect(\DB::raw('(SELECT COUNT(*) FROM comments WHERE post_id = posts._id AND parent_id IS NULL) as comments_count'));
    }
}
