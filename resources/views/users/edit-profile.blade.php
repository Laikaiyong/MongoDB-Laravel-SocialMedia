@extends('layouts.app')

@section('title', 'Edit Profile')

@section('content')
<div class="main-card" style="max-width: 600px;">
    <h1 style="font-size: 24px; font-weight: bold; margin-bottom: 20px;">Edit Your Profile</h1>

    <form action="{{ route('profile.update') }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label class="form-label">Full Name</label>
            <input type="text" name="full_name" class="form-input" value="{{ $user->profile['full_name'] ?? '' }}">
            @error('full_name')
                <span class="form-error">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label class="form-label">Bio</label>
            <textarea name="bio" class="form-textarea">{{ $user->profile['bio'] ?? '' }}</textarea>
            @error('bio')
                <span class="form-error">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label class="form-label">Location</label>
            <input type="text" name="location" class="form-input" value="{{ $user->profile['location'] ?? '' }}">
            @error('location')
                <span class="form-error">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label class="form-label">Website</label>
            <input type="url" name="website" class="form-input" value="{{ $user->profile['website'] ?? '' }}">
            @error('website')
                <span class="form-error">{{ $message }}</span>
            @enderror
        </div>

        <div style="display: flex; gap: 10px;">
            <button type="submit" class="btn btn-primary">Save Changes</button>
            <a href="{{ route('profile.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
