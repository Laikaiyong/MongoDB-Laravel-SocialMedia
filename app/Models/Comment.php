<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Comment extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'comments';
    public $timestamps = true;

    protected $fillable = [
        'post_id',
        'user_id',
        'parent_id',
        'content',
        'likes_count',
        'created_at',
        'updated_at',
    ];

    protected $casts = [
        'likes_count' => 'integer',
    ];

    // Relationships
    public function post()
    {
        return $this->belongsTo(Post::class, 'post_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function replies()
    {
        return $this->hasMany(Comment::class, 'parent_id', '_id');
    }

    public function parent()
    {
        return $this->belongsTo(Comment::class, 'parent_id', '_id');
    }

    public function likes()
    {
        return $this->hasMany(Like::class, 'likeable_id')
                    ->where('likeable_type', self::class);
    }
}
