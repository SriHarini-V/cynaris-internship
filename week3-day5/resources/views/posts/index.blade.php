
@extends('posts.layouts.app')

@section('title', 'All Posts')

@section('content')

<div class="card">

    <div style="display:flex; justify-content:space-between; align-items:center;">
        <div>
            <h1>My Posts</h1>
            <p style="color:#887b99; margin-top:8px;">
                Manage all your blog posts here.
            </p>
        </div>

        <a href="{{ route('posts.create') }}" class="btn">
            + Create Post
        </a>
    </div>

    @if(session('success'))
        <p style="color:green; margin-top:20px;">
            {{ session('success') }}
        </p>
    @endif

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Author</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            @forelse($posts as $post)
                <tr>
                    <td>{{ $post->id }}</td>
                    <td>{{ $post->title }}</td>
                    <td>{{ $post->author }}</td>

                    <td>
                        <div class="actions">

                            <a href="{{ route('posts.edit', $post->id) }}"
                               class="btn">
                                Edit
                            </a>

                            <form action="{{ route('posts.destroy', $post->id) }}"
                                  method="POST">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn danger"
                                        onclick="return confirm('Delete this post?')">
                                    Delete
                                </button>
                            </form>

                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" style="text-align:center;">
                        No posts found. Create your first post!
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div style="margin-top:20px;">
        {{ $posts->links() }}
    </div>

</div>

@endsection
