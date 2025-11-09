@extends('layouts.app')

@section('title', 'Create Post')

@section('content')
<div class="main-card" style="max-width: 600px;">
    <h1 style="font-size: 24px; font-weight: bold; margin-bottom: 20px;">Create a New Post</h1>

    <form action="{{ route('posts.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label class="form-label">What's on your mind?</label>
            <textarea name="content" class="form-textarea" required style="min-height: 200px;"></textarea>
            @error('content')
                <span class="form-error">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label class="form-label">Tags (comma-separated)</label>
            <input type="text" name="tags" class="form-input" placeholder="e.g., laravel, mongodb, php">
            <small style="color: #666; display: block; margin-top: 5px;">Separate tags with commas</small>
        </div>

        <div style="display: flex; gap: 10px;">
            <button type="submit" class="btn btn-primary">Post</button>
            <a href="{{ route('dashboard') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
