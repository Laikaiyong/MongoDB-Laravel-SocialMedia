@extends('layouts.app')

@section('title', 'Search Users')

@section('content')
<div class="main-card">
    <h1 style="font-size: 24px; font-weight: bold; margin-bottom: 20px;">Search</h1>

    <form action="{{ route('search') }}" method="GET" style="margin-bottom: 20px;">
        <div style="display: flex; gap: 10px;">
            <input type="text" name="q" class="form-input" placeholder="Search users..." value="{{ $query }}" style="flex: 1;">
            <button type="submit" class="btn btn-primary">Search</button>
        </div>
    </form>

    @if($query)
        <div style="margin-top: 20px;">
            @if($users->count())
                <h2 style="font-size: 16px; font-weight: bold; margin-bottom: 15px;">Results for "{{ $query }}"</h2>
            @else
                <h2 style="font-size: 16px; font-weight: bold; margin-bottom: 15px; color: #666;">No users found for "{{ $query }}"</h2>
            @endif
        </div>
    @else
        <div style="margin-top: 20px;">
            <h2 style="font-size: 16px; font-weight: bold; margin-bottom: 15px;">Suggested Users to Follow</h2>
        </div>
    @endif

    @if($users->count())
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 15px; margin-top: 20px;">
            @foreach($users as $user)
                <div style="border: 1px solid #eaeaea; border-radius: 8px; padding: 15px; text-align: center;">
                    <a href="{{ route('users.show', $user) }}" style="text-decoration: none; color: #333;">
                        <img src="{{ $user->profile['avatar'] }}" alt="" style="width: 80px; height: 80px; border-radius: 50%; object-fit: cover; margin-bottom: 12px;">
                        <div style="font-weight: 600; margin-bottom: 4px;">{{ $user->profile['full_name'] ?? $user->username }}</div>
                        <div style="color: #666; font-size: 13px; margin-bottom: 8px;">{{ '@'.$user->username }}</div>
                    </a>

                    @if($user->profile['bio'] ?? null)
                        <div style="color: #666; font-size: 12px; margin-bottom: 10px; line-height: 1.4;">{{ substr($user->profile['bio'], 0, 60) }}{{ strlen($user->profile['bio'] ?? '') > 60 ? '...' : '' }}</div>
                    @endif

                    <div style="color: #999; font-size: 12px; margin-bottom: 12px;">
                        👥 {{ $user->stats['followers_count'] ?? 0 }} followers
                    </div>

                    @if(Auth::check())
                    <form action="{{ route('users.follow', $user) }}" method="POST" style="display: inline;">
                        @csrf
                        <button type="submit" class="btn btn-primary" style="width: 100%; white-space: nowrap;">
                            @if(in_array($user->_id, Auth::user()->following_ids ?? []))
                                Unfollow
                            @else
                                Follow
                            @endif
                        </button>
                    </form>
                    @else
                    <a href="{{ route('login') }}" class="btn btn-primary" style="width: 100%; white-space: nowrap; display: inline-block; text-align: center; text-decoration: none;">
                        Follow
                    </a>
                    @endif
                </div>
            @endforeach
        </div>
    @elseif($query)
        <div style="padding: 40px 20px; text-align: center; color: #666;">
            Try searching for a different username or name
        </div>
    @else
        <div style="padding: 40px 20px; text-align: center; color: #666;">
            No users available to follow at the moment
        </div>
    @endif
</div>
@endsection
