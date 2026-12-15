
@extends('posts.layouts.app')

@section('title', 'Create Post')

@section('content')

<div class="card">

    <h1>Create New Post</h1>

    <p style="color:#887b99; margin:10px 0 25px;">
        Add a new post to your collection.
    </p>

    <form action="{{ route('posts.store') }}" method="POST">

        @csrf

        <label>Post Title</label>
        <input
            type="text"
            name="title"
            placeholder="Enter post title"
            value="{{ old('title') }}"
        >
        @error('title')
            <p class="error">{{ $message }}</p>
        @enderror

        <label>Author Name</label>
        <input
            type="text"
            name="author"
            placeholder="Enter author name"
            value="{{ old('author') }}"
        >
        @error('author')
            <p class="error">{{ $message }}</p>
        @enderror

        <label>Post Content</label>
        <textarea
            name="content"
            rows="7"
            placeholder="Write your post here..."
        >{{ old('content') }}</textarea>
        @error('content')
            <p class="error">{{ $message }}</p>
        @enderror

        <button type="submit" class="btn">
            Save Post
        </button>

        <a href="{{ route('posts.index') }}"
           class="btn danger">
            Cancel
        </a>

    </form>

</div>

@endsection

