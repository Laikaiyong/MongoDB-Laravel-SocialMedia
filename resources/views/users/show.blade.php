@extends('layouts.app')

@section('title', $user->username . ' Profile')

@section('content')
<!-- Profile Header -->
<div class="main-card">
    <div style="height: 150px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 8px 8px 0 0; margin: -20px -20px 20px -20px;"></div>

    <div style="display: flex; justify-content: space-between; align-items: flex-start;">
        <div style="display: flex; gap: 20px;">
            <img src="{{ $user->profile['avatar'] }}" alt="" style="width: 120px; height: 120px; border-radius: 50%; border: 4px solid white; margin-top: -60px; object-fit: cover;">
            <div>
                <h1 style="font-size: 24px; font-weight: bold;">{{ $user->profile['full_name'] ?? $user->username }}</h1>
                <p style="color: #666; margin-bottom: 10px;">@{{ $user->username }}</p>
                @if($user->profile['bio'])
                    <p style="margin-bottom: 10px;">{{ $user->profile['bio'] }}</p>
                @endif
                <div style="display: flex; gap: 20px; font-size: 14px; color: #666;">
                    @if($user->profile['location'])
                        <span>📍 {{ $user->profile['location'] }}</span>
                    @endif
                    @if($user->profile['website'])
                        <span>🔗 <a href="{{ $user->profile['website'] }}" target="_blank">{{ $user->profile['website'] }}</a></span>
                    @endif
                </div>
            </div>
        </div>
        <form action="{{ route('users.follow', $user) }}" method="POST">
            @csrf
            @if($isFollowing)
                <button type="submit" class="btn btn-secondary">Unfollow</button>
            @else
                <button type="submit" class="btn btn-primary">Follow</button>
            @endif
        </form>
    </div>

    <div style="display: flex; gap: 30px; margin-top: 20px; padding-top: 20px; border-top: 1px solid #eaeaea; font-size: 14px;">
        <div><strong>{{ $user->stats['posts_count'] }}</strong> Posts</div>
        <div><strong>{{ $user->stats['followers_count'] }}</strong> Followers</div>
        <div><strong>{{ $user->stats['following_count'] }}</strong> Following</div>
    </div>
</div>

<!-- Posts -->
<div style="margin-top: 20px;">
    <h2 style="font-size: 18px; font-weight: bold; margin-bottom: 15px;">Posts</h2>

    @if($user->posts->count())
        @foreach($user->posts as $post)
            <div class="main-card">
                <div style="font-size: 15px; margin-bottom: 10px;">{{ Str::limit($post->content, 200) }}</div>
                <div style="color: #666; font-size: 13px; margin-bottom: 10px;">
                    ❤️ {{ $post->stats['likes_count'] }} · 💬 {{ $post->stats['comments_count'] }}
                </div>
                <a href="{{ route('posts.show', $post) }}" class="btn btn-secondary">View</a>
            </div>
        @endforeach
    @else
        <div style="padding: 20px; text-align: center; color: #666;">
            No posts yet.
        </div>
    @endif
</div>
@endsection
