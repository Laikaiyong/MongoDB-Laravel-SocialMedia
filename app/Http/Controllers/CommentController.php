<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Post;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(Request $request, Post $post)
    {
        $validated = $request->validate([
            'content' => 'required|string|max:2000',
            'parent_id' => 'nullable|exists:mongodb.comments,_id',
        ]);

        $parentId = $validated['parent_id'] ?? null;

        $comment = Comment::create([
            'post_id' => $post->_id,
            'user_id' => auth()->id(),
            'parent_id' => $parentId,
            'content' => $validated['content'],
            'likes_count' => 0,
        ]);

        // Update post comment count (only for top-level comments)
        if (!$parentId) {
            $post->update([
                'stats' => array_merge($post->stats, [
                    'comments_count' => $post->stats['comments_count'] + 1,
                ]),
            ]);
        }

        return back()->with('success', 'Comment added successfully!');
    }

    public function update(Request $request, Comment $comment)
    {
        if ($comment->user_id != auth()->id()) {
            abort(403);
        }

        $validated = $request->validate([
            'content' => 'required|string|max:2000',
        ]);

        $comment->update($validated);

        return back()->with('success', 'Comment updated successfully!');
    }

    public function destroy(Comment $comment)
    {
        if ($comment->user_id != auth()->id()) {
            abort(403);
        }

        $post = Post::find($comment->post_id);

        // Update post comment count (only for top-level comments)
        if (!$comment->parent_id) {
            $post->update([
                'stats' => array_merge($post->stats, [
                    'comments_count' => max(0, $post->stats['comments_count'] - 1),
                ]),
            ]);
        }

        // Delete all replies to this comment
        Comment::where('parent_id', $comment->_id)->delete();

        $comment->delete();

        return back()->with('success', 'Comment deleted successfully!');
    }

    public function toggleLike(Comment $comment)
    {
        $userId = auth()->id();

        $like = Like::where('user_id', $userId)
                    ->where('likeable_type', Comment::class)
                    ->where('likeable_id', $comment->_id)
                    ->first();

        if ($like) {
            $like->delete();
            $comment->decrement('likes_count');
        } else {
            Like::create([
                'user_id' => $userId,
                'likeable_type' => Comment::class,
                'likeable_id' => $comment->_id,
            ]);
            $comment->increment('likes_count');
        }

        return back();
    }
}
