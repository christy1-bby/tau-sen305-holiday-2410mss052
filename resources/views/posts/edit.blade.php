@extends('layouts.app')

@section('title', 'Edit post')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h1 class="h4 mb-3">Edit post</h1>
                    @include('posts._form', [
                        'action' => route('posts.update', $post),
                        'method' => 'PUT',
                        'submit' => 'Save changes',
                    ])
                </div>
            </div>
        </div>
    </div>
@endsection
