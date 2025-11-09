<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Like;
use App\Models\Comment;
use App\Models\User;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();

        // Always show all posts, no filters - both authenticated and unauthenticated users see the same feed
        $posts = Post::orderBy('created_at', 'desc')
                     ->simplePaginate(10);

        // Lazy load users
        $userIds = $posts->pluck('user_id')->unique();
        $users = User::whereIn('_id', $userIds)->get();
        // Create a map with string representation of ObjectId as key
        $userMap = $users->reduce(function($carry, $user) {
            $carry[(string)$user->_id] = $user;
            return $carry;
        }, []);

        $posts->each(function($post) use ($userMap) {
            $userKey = (string)$post->user_id;
            $post->setRelation('user', $userMap[$userKey] ?? null);
        });

        // Add like status for current user (if authenticated)
        if ($user) {
            $posts->each(function($post) use ($user) {
                $post->is_liked = Like::where('user_id', $user->_id)
                                      ->where('likeable_type', Post::class)
                                      ->where('likeable_id', $post->_id)
                                      ->exists();
            });
        } else {
            $posts->each(function($post) {
                $post->is_liked = false;
            });
        }

        return view('posts.feed', compact('posts', 'user'));
    }

    public function create()
    {
        return view('posts.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'content' => 'required|string|max:5000',
            'media' => 'nullable|array',
            'tags' => 'nullable|array',
        ]);

        $post = Post::create([
            'user_id' => auth()->id(),
            'content' => $validated['content'],
            'media' => $validated['media'] ?? [],
            'stats' => [
                'likes_count' => 0,
                'comments_count' => 0,
                'shares_count' => 0,
            ],
            'tags' => $validated['tags'] ?? [],
        ]);

        // Update user's post count
        $user = auth()->user();
        $user->update([
            'stats' => array_merge($user->stats, [
                'posts_count' => $user->stats['posts_count'] + 1,
            ]),
        ]);

        return redirect()->route('dashboard')->with('success', 'Post created successfully!');
    }

    public function show(Post $post)
    {
        // Manually load user for this post
        $postUser = User::find($post->user_id);
        $post->setRelation('user', $postUser);

        $user = auth()->user();
        if ($user) {
            $post->is_liked = Like::where('user_id', $user->_id)
                                   ->where('likeable_type', Post::class)
                                   ->where('likeable_id', $post->_id)
                                   ->exists();
        } else {
            $post->is_liked = false;
        }

        $comments = Comment::where('post_id', $post->_id)
                           ->whereNull('parent_id')
                           ->orderBy('created_at', 'desc')
                           ->simplePaginate(20);

        // Lazy load users for comments
        $commentUserIds = $comments->pluck('user_id')->unique();
        $commentUsers = User::whereIn('_id', $commentUserIds)->get();
        // Create a map with string representation of ObjectId as key
        $commentUserMap = $commentUsers->reduce(function($carry, $user) {
            $carry[(string)$user->_id] = $user;
            return $carry;
        }, []);

        $comments->each(function($comment) use ($commentUserMap) {
            $userKey = (string)$comment->user_id;
            $comment->setRelation('user', $commentUserMap[$userKey] ?? null);
        });

        return view('posts.show', compact('post', 'comments', 'user'));
    }

    public function edit(Post $post)
    {
        if ($post->user_id != auth()->id()) {
            abort(403);
        }

        return view('posts.edit', compact('post'));
    }

    public function update(Request $request, Post $post)
    {
        if ($post->user_id != auth()->id()) {
            abort(403);
        }

        $validated = $request->validate([
            'content' => 'required|string|max:5000',
            'tags' => 'nullable|array',
        ]);

        $post->update($validated);

        return redirect()->route('posts.show', $post)->with('success', 'Post updated successfully!');
    }

    public function destroy(Post $post)
    {
        if ($post->user_id != auth()->id()) {
            abort(403);
        }

        // Delete associated comments and likes
        Comment::where('post_id', $post->_id)->delete();
        Like::where('likeable_id', $post->_id)
            ->where('likeable_type', Post::class)
            ->delete();

        // Update user post count
        $user = auth()->user();
        $user->update([
            'stats' => array_merge($user->stats, [
                'posts_count' => max(0, $user->stats['posts_count'] - 1),
            ]),
        ]);

        $post->delete();

        return redirect()->route('dashboard')->with('success', 'Post deleted successfully!');
    }

    public function toggleLike(Post $post)
    {
        $user = auth()->user();

        if (!$user) {
            return redirect()->route('login')->with('error', 'Please log in to like posts');
        }

        $like = Like::where('user_id', $user->_id)
                    ->where('likeable_type', Post::class)
                    ->where('likeable_id', $post->_id)
                    ->first();

        if ($like) {
            $like->delete();
            // Manually update stats for MongoDB nested field
            $post->update([
                'stats' => array_merge($post->stats, [
                    'likes_count' => max(0, $post->stats['likes_count'] - 1),
                ]),
            ]);
            $liked = false;
        } else {
            Like::create([
                'user_id' => $user->_id,
                'likeable_type' => Post::class,
                'likeable_id' => $post->_id,
            ]);
            // Manually update stats for MongoDB nested field
            $post->update([
                'stats' => array_merge($post->stats, [
                    'likes_count' => $post->stats['likes_count'] + 1,
                ]),
            ]);
            $liked = true;
        }

        return back()->with('liked', $liked);
    }
}
