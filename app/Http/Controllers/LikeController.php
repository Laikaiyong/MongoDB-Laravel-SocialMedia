<?php

namespace App\Http\Controllers;

use App\Models\Like;
use App\Models\Post;
use App\Models\Comment;
use App\Models\User;
use Illuminate\Http\Request;

class LikeController extends Controller
{
    public function togglePostLike(Post $post)
    {
        $userId = auth()->id();

        $like = Like::where('user_id', $userId)
                    ->where('likeable_type', Post::class)
                    ->where('likeable_id', $post->_id)
                    ->first();

        if ($like) {
            // Unlike
            $like->delete();
            $post->decrement('stats.likes_count');
            $liked = false;
        } else {
            // Like
            Like::create([
                'user_id' => $userId,
                'likeable_type' => Post::class,
                'likeable_id' => $post->_id,
            ]);
            $post->increment('stats.likes_count');
            $liked = true;
        }

        return response()->json([
            'liked' => $liked,
            'likes_count' => $post->fresh()->stats['likes_count'],
        ]);
    }

    public function toggleCommentLike(Comment $comment)
    {
        $userId = auth()->id();

        $like = Like::where('user_id', $userId)
                    ->where('likeable_type', Comment::class)
                    ->where('likeable_id', $comment->_id)
                    ->first();

        if ($like) {
            // Unlike
            $like->delete();
            $comment->decrement('likes_count');
            $liked = false;
        } else {
            // Like
            Like::create([
                'user_id' => $userId,
                'likeable_type' => Comment::class,
                'likeable_id' => $comment->_id,
            ]);
            $comment->increment('likes_count');
            $liked = true;
        }

        return response()->json([
            'liked' => $liked,
            'likes_count' => $comment->fresh()->likes_count,
        ]);
    }

    public function getPostLikes(Post $post)
    {
        $likes = Like::where('likeable_id', $post->_id)
                     ->where('likeable_type', Post::class)
                     ->orderBy('created_at', 'desc')
                     ->simplePaginate(20);

        // Lazy load users
        $userIds = $likes->pluck('user_id')->unique();
        $users = User::whereIn('_id', $userIds)->get()->keyBy('_id');
        $likes->each(function($like) use ($users) {
            $like->setRelation('user', $users[$like->user_id] ?? null);
        });

        return response()->json($likes);
    }

    public function getCommentLikes(Comment $comment)
    {
        $likes = Like::where('likeable_id', $comment->_id)
                     ->where('likeable_type', Comment::class)
                     ->orderBy('created_at', 'desc')
                     ->simplePaginate(20);

        // Lazy load users
        $userIds = $likes->pluck('user_id')->unique();
        $users = User::whereIn('_id', $userIds)->get()->keyBy('_id');
        $likes->each(function($like) use ($users) {
            $like->setRelation('user', $users[$like->user_id] ?? null);
        });

        return response()->json($likes);
    }
}
