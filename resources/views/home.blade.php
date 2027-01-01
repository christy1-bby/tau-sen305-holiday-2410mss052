@extends('layouts.app')

@section('title', 'Home | Multi-User Blog')

@section('content')
    <div class="mb-4">
        <h1 class="h3">Latest posts</h1>
        <p class="text-muted mb-0">Read posts from our writers, filter by category or search.</p>
    </div>

    <form method="GET" action="{{ route('home') }}" class="row g-2 mb-4">
        <div class="col-12 col-md-5">
            <input type="text" name="search" value="{{ request('search') }}"
                   class="form-control" placeholder="Search posts...">
        </div>
        <div class="col-8 col-md-4">
            <select name="category" class="form-select">
                <option value="">All categories</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->slug }}" @selected(request('category') === $category->slug)>
                        {{ $category->name }} ({{ $category->posts_count }})
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-4 col-md-3 d-grid">
            <button type="submit" class="btn btn-primary">Filter</button>
        </div>
    </form>

    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
        @forelse ($posts as $post)
            <div class="col">
                <div class="card h-100 shadow-sm">
                    <div class="card-body d-flex flex-column">
                        <a href="{{ route('home', ['category' => $post->category->slug]) }}" class="badge text-bg-primary text-decoration-none align-self-start mb-2">{{ $post->category->name }}</a>
                        <h2 class="h5 card-title">
                            <a href="{{ route('posts.show', $post->slug) }}" class="text-decoration-none text-dark">{{ $post->title }}</a>
                        </h2>
                        <p class="card-text text-muted">{{ \Illuminate\Support\Str::limit($post->body, 120) }}</p>
                        <div class="mt-auto small text-muted">
                            By {{ $post->user->name }} &middot; {{ $post->published_at->format('M d, Y') }}
                            &middot; {{ $post->comments_count }} {{ \Illuminate\Support\Str::plural('comment', $post->comments_count) }}
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info mb-0">No posts found. Try a different search or category.</div>
            </div>
        @endforelse
    </div>

    <div class="mt-4">
        {{ $posts->links() }}
    </div>
@endsection
