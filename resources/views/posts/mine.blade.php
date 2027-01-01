@extends('layouts.app')

@section('title', 'My posts')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">My posts</h1>
        <a href="{{ route('posts.create') }}" class="btn btn-primary">New post</a>
    </div>

    @if ($posts->isEmpty())
        <div class="alert alert-info">You have not written any posts yet.</div>
    @else
        <div class="table-responsive">
            <table class="table table-striped align-middle bg-white">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Category</th>
                        <th>Status</th>
                        <th>Comments</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($posts as $post)
                        <tr>
                            <td><a href="{{ route('posts.show', $post->slug) }}">{{ $post->title }}</a></td>
                            <td>{{ $post->category->name }}</td>
                            <td>
                                @if ($post->status === 'published')
                                    <span class="badge text-bg-success">Published</span>
                                @else
                                    <span class="badge text-bg-warning">Draft</span>
                                @endif
                            </td>
                            <td>{{ $post->comments_count }}</td>
                            <td class="text-end">
                                <a href="{{ route('posts.edit', $post) }}" class="btn btn-outline-primary btn-sm">Edit</a>
                                <form method="POST" action="{{ route('posts.destroy', $post) }}" class="d-inline"
                                      onsubmit="return confirm('Delete this post?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{ $posts->links() }}
    @endif
@endsection
