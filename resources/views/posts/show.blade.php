@extends('layouts.app')

@section('title', $post->title)

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <article class="card shadow-sm mb-4">
                <div class="card-body">
                    <a href="{{ route('home', ['category' => $post->category->slug]) }}" class="badge text-bg-primary text-decoration-none mb-2">{{ $post->category->name }}</a>
                    @if ($post->status === 'draft')
                        <span class="badge text-bg-warning mb-2">Draft (only you can see this)</span>
                    @endif
                    <h1 class="h2">{{ $post->title }}</h1>
                    <p class="text-muted small">
                        By {{ $post->user->name }} &middot;
                        {{ $post->published_at?->format('M d, Y') ?? 'Not published yet' }}
                    </p>
                    <div class="mb-3">{!! nl2br(e($post->body)) !!}</div>

                    @can('update', $post)
                        <div class="d-flex gap-2">
                            <a href="{{ route('posts.edit', $post) }}" class="btn btn-outline-primary btn-sm">Edit</a>
                            <form method="POST" action="{{ route('posts.destroy', $post) }}"
                                  onsubmit="return confirm('Delete this post?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm">Delete</button>
                            </form>
                        </div>
                    @endcan
                </div>
            </article>

            <section id="comments">
                <h2 class="h4 mb-3">Comments ({{ $post->comments->count() }})</h2>

                @forelse ($post->comments as $comment)
                    <div class="card mb-2">
                        <div class="card-body py-2 d-flex justify-content-between align-items-start">
                            <div>
                                <strong>{{ $comment->user->name }}</strong>
                                <small class="text-muted">{{ $comment->created_at->diffForHumans() }}</small>
                                <p class="mb-0">{{ $comment->body }}</p>
                            </div>
                            @can('delete', $comment)
                                <form method="POST" action="{{ route('comments.destroy', $comment) }}"
                                      onsubmit="return confirm('Delete this comment?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm">Delete</button>
                                </form>
                            @endcan
                        </div>
                    </div>
                @empty
                    <p class="text-muted">No comments yet. Be the first to comment.</p>
                @endforelse

                @if ($post->status === 'published')
                    @auth
                        <form method="POST" action="{{ route('comments.store', $post) }}" class="mt-3">
                            @csrf
                            <label for="body" class="form-label">Add a comment</label>
                            <textarea id="body" name="body" rows="3"
                                      class="form-control @error('body') is-invalid @enderror"
                                      placeholder="Write a comment...">{{ old('body') }}</textarea>
                            @error('body')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <button type="submit" class="btn btn-primary mt-2">Post comment</button>
                        </form>
                    @else
                        <p class="mt-3"><a href="{{ route('login') }}">Log in</a> to write a comment.</p>
                    @endauth
                @endif
            </section>
        </div>
    </div>
@endsection
