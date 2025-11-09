@extends('layouts.app')

@section('title', 'Edit Post')

@section('content')
<div class="main-card" style="max-width: 600px;">
    <h1 style="font-size: 24px; font-weight: bold; margin-bottom: 20px;">Edit Post</h1>

    <form action="{{ route('posts.update', $post) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label class="form-label">Content</label>
            <textarea name="content" class="form-textarea" required style="min-height: 200px;">{{ $post->content }}</textarea>
            @error('content')
                <span class="form-error">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label class="form-label">Tags (comma-separated)</label>
            <input type="text" name="tags" class="form-input" value="{{ implode(',', $post->tags) }}">
        </div>

        <div style="display: flex; gap: 10px;">
            <button type="submit" class="btn btn-primary">Save Changes</button>
            <a href="{{ route('posts.show', $post) }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
