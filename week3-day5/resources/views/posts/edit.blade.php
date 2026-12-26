
@extends('posts.layouts.app')

@section('title', 'Edit Post')

@section('content')

<div class="card">

    <h1>Edit Post</h1>

    <p style="color:#887b99; margin:10px 0 25px;">
        Update your post details.
    </p>

    <form action="{{ route('posts.update', $post->id) }}" method="POST">

        @csrf
        @method('PUT')

        <label>Post Title</label>
        <input
            type="text"
            name="title"
            value="{{ old('title', $post->title) }}"
        >
        @error('title')
            <p class="error">{{ $message }}</p>
        @enderror

        <label>Author Name</label>
        <input
            type="text"
            name="author"
            value="{{ old('author', $post->author) }}"
        >
        @error('author')
            <p class="error">{{ $message }}</p>
        @enderror

        <label>Post Content</label>
        <textarea name="content" rows="7">{{ old('content', $post->content) }}</textarea>
        @error('content')
            <p class="error">{{ $message }}</p>
        @enderror

        <button type="submit" class="btn">
            Update Post
        </button>

        <a href="{{ route('posts.index') }}" class="btn danger">
            Cancel
        </a>

    </form>

</div>

@endsection
