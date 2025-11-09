@extends('layouts.app')

@section('title', 'Post')

@section('content')
<!-- Post -->
<div class="main-card">
    <div style="display: flex; justify-content: space-between; margin-bottom: 12px;">
        <a href="{{ route('users.show', $post->user) }}" style="display: flex; align-items: center; gap: 10px; text-decoration: none; color: #333;">
            <img src="{{ $post->user->profile['avatar'] }}" alt="" style="width: 48px; height: 48px; border-radius: 50%; object-fit: cover;">
            <div>
                <div style="font-weight: 600; font-size: 14px;">{{ $post->user->profile['full_name'] ?? $post->user->username }}</div>
                <div style="color: #666; font-size: 13px;">{{ '@'.$post->user->username }}</div>
            </div>
        </a>
        <span style="color: #666; font-size: 13px;">{{ is_object($post->created_at) && !empty($post->created_at) ? $post->created_at->diffForHumans() : 'Recently' }}</span>
    </div>

    <div style="font-size: 15px; line-height: 1.5; margin-bottom: 12px; color: #333;">
        {{ $post->content }}
    </div>

    @if($post->media)
        <div style="margin-bottom: 12px;">
            @foreach($post->media as $media)
                @if($media['type'] == 'image')
                    <img src="{{ $media['url'] }}" alt="" style="max-width: 100%; border-radius: 12px; max-height: 500px;">
                @endif
            @endforeach
        </div>
    @endif

    <div style="display: flex; justify-content: space-between; padding: 12px 0; border-top: 1px solid #eaeaea; border-bottom: 1px solid #eaeaea; color: #666; font-size: 13px;">
        <form action="{{ route('posts.like', $post) }}" method="POST" style="display: inline;">
            @csrf
            <button type="submit" style="background: none; border: none; color: #666; cursor: pointer; font-size: 13px;">
                {{ Auth::check() && $post->is_liked ? '❤️' : '🤍' }} {{ $post->stats['likes_count'] }}
            </button>
        </form>
        <div>💬 {{ $post->stats['comments_count'] }}</div>
    </div>

    @if(Auth::check() && Auth::user()->_id == $post->user_id)
        <div style="display: flex; gap: 10px; margin-top: 12px;">
            <a href="{{ route('posts.edit', $post) }}" class="btn btn-secondary">Edit</a>
            <form action="{{ route('posts.destroy', $post) }}" method="POST" style="display: inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger" onclick="return confirm('Delete this post?')">Delete</button>
            </form>
        </div>
    @endif
</div>

<!-- Comments -->
<div class="main-card" style="margin-top: 20px;">
    <h2 style="font-size: 18px; font-weight: bold; margin-bottom: 20px;">Comments</h2>

    <!-- Add Comment -->
    @if(Auth::check())
    <form action="{{ route('comments.store', $post) }}" method="POST" style="margin-bottom: 20px;">
        @csrf
        <div style="display: flex; gap: 10px; margin-bottom: 10px;">
            <img src="{{ Auth::user()->profile['avatar'] }}" alt="" style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover;">
            <textarea name="content" placeholder="Write a comment..." class="form-textarea" style="flex: 1; min-height: 60px;"></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Comment</button>
    </form>
    @else
    <div style="padding: 20px; text-align: center; color: #666; background-color: #f5f5f5; border-radius: 8px; margin-bottom: 20px;">
        <p>Please <a href="{{ route('login') }}" style="color: #0066cc; text-decoration: none;">log in</a> to comment on this post.</p>
    </div>
    @endif

    <hr style="margin: 20px 0; border: none; border-top: 1px solid #eaeaea;">

    <!-- Comments List -->
    @foreach($comments as $comment)
        <div style="margin-bottom: 20px;">
            <div style="display: flex; gap: 10px;">
                <img src="{{ $comment->user->profile['avatar'] }}" alt="" style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover;">
                <div style="flex: 1;">
                    <div style="display: flex; gap: 10px; margin-bottom: 4px;">
                        <strong style="font-weight: 600; font-size: 13px;">{{ $comment->user->profile['full_name'] ?? $comment->user->username }}</strong>
                        <span style="color: #666; font-size: 13px;">{{ is_object($comment->created_at) && !empty($comment->created_at) ? $comment->created_at->diffForHumans() : 'Recently' }}</span>
                    </div>
                    <div style="font-size: 13px; color: #333;">{{ $comment->content }}</div>

                    <div style="display: flex; gap: 15px; margin-top: 8px; font-size: 12px; color: #666;">
                        <a href="#" style="color: #666; text-decoration: none;">❤️ {{ $comment->likes_count }}</a>
                        @if(Auth::check() && Auth::user()->_id == $comment->user_id)
                            <form action="{{ route('comments.destroy', $comment) }}" method="POST" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" style="background: none; border: none; color: #666; cursor: pointer; font-size: 12px;" onclick="return confirm('Delete comment?')">Delete</button>
                            </form>
                        @endif
                    </div>

                    <!-- Replies -->
                    @if($comment->replies->count() > 0)
                        <div style="margin-top: 15px; padding-left: 20px; border-left: 2px solid #eaeaea;">
                            @foreach($comment->replies as $reply)
                                <div style="margin-bottom: 12px;">
                                    <div style="display: flex; gap: 8px;">
                                        <img src="{{ $reply->user->profile['avatar'] }}" alt="" style="width: 32px; height: 32px; border-radius: 50%; object-fit: cover;">
                                        <div style="flex: 1; font-size: 12px;">
                                            <strong>{{ $reply->user->profile['full_name'] ?? $reply->user->username }}</strong>
                                            <div style="color: #333; margin-top: 3px;">{{ $reply->content }}</div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection
