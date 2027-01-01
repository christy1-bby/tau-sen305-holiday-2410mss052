@extends('layouts.app')

@section('title', 'New post')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h1 class="h4 mb-3">Create a new post</h1>
                    @include('posts._form', [
                        'action' => route('posts.store'),
                        'method' => 'POST',
                        'submit' => 'Create post',
                        'post' => null,
                    ])
                </div>
            </div>
        </div>
    </div>
@endsection
