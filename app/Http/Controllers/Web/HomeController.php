<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    /** Public home page: published posts, category filter, search, pagination. */
    public function index(Request $request): View
    {
        $posts = Post::query()
            ->published()
            ->inCategory($request->string('category')->trim()->toString())
            ->search($request->string('search')->trim()->toString())
            ->with(['user', 'category'])
            ->withCount('comments')
            ->latest('published_at')
            ->paginate(9)
            ->withQueryString();

        $categories = Category::query()
            ->withCount(['posts' => fn ($q) => $q->published()])
            ->orderBy('name')
            ->get();

        return view('home', compact('posts', 'categories'));
    }
}
