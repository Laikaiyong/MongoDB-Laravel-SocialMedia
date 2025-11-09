@extends('layouts.app')

@section('title', 'Feed')

@section('content')
<!-- Post Compose -->
@if($user)
<div class="main-card">
    <form action="{{ route('posts.store') }}" method="POST">
        @csrf
        <div style="display: flex; gap: 15px; margin-bottom: 15px;">
            <img src="{{ $user->profile['avatar'] ?? 'https://via.placeholder.com/48' }}" alt="" style="width: 48px; height: 48px; border-radius: 50%; object-fit: cover;">
            <textarea name="content" placeholder="What's happening?!" class="form-textarea" style="flex: 1; min-height: 80px;"></textarea>
        </div>
        <div style="display: flex; justify-content: flex-end;">
            <button type="submit" class="btn btn-primary">Post</button>
        </div>
    </form>
</div>
@endif

<!-- Posts Feed -->
@foreach($posts as $post)
    @if($post->user)
    <div class="main-card">
        <div style="display: flex; justify-content: space-between; margin-bottom: 12px;">
            <div style="display: flex; align-items: center; gap: 10px; text-decoration: none; color: #333;">
                <img src="{{ $post->user->profile['avatar'] ?? 'https://via.placeholder.com/48' }}" alt="" style="width: 48px; height: 48px; border-radius: 50%; object-fit: cover;">
                <div>
                    <div style="font-weight: 600; font-size: 14px;">{{ $post->user->profile['full_name'] ?? $post->user->username ?? 'Unknown User' }}</div>
                    <div style="color: #666; font-size: 13px;">{{ '@'.$post->user->username ?? 'unknown' }}</div>
                </div>
            </div>
            <span style="color: #666; font-size: 13px;">{{ is_object($post->created_at) ? $post->created_at->diffForHumans() : 'Recently' }}</span>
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
                    {{ $post->is_liked ? '❤️' : '🤍' }} {{ $post->stats['likes_count'] }}
                </button>
            </form>
            <div>💬 {{ $post->stats['comments_count'] }}</div>
            <div>↗️ {{ $post->stats['shares_count'] }}</div>
        </div>

        <div style="padding: 8px 0; margin-top: 8px;">
            <a href="{{ route('posts.show', $post) }}" style="color: #666; font-size: 13px; text-decoration: none;">
                {{ $post->stats['comments_count'] > 0 ? 'View all ' . $post->stats['comments_count'] . ' comments' : 'Add a comment' }}
            </a>
        </div>
    </div>
    @endif
@endforeach

<!-- Pagination -->
<div style="display: flex; justify-content: center; gap: 10px; margin-top: 20px;">
    {{ $posts->links() }}
</div>

@if($posts->isEmpty())
    <div style="padding: 40px 20px; text-align: center; color: #666;">
        No posts yet. Start following users!
    </div>
@endif
@endsection
