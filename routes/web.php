<?php

use App\Models\Category;
use App\Models\Post;
use App\Models\Shirt;
use App\Models\User;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Route;



Route::get('/', function () {
    return view('home', ['name' => 'Halaman Home', 'title' => 'home']);
});
Route::get('/about', function () {
    return view('about');
});


Route::get('posts', function () {
    $posts = Post::all();
    $search = request('search');

    if ($search) {
        $posts->where('title', 'like', '%' . $search . '%')->get();
    }

    return view('blog/index', ['title' => 'blog', 'posts' => $posts]);
});
route::get('post/{post:slug}', function (Post $post) {
    return view('blog/post', ['title' => 'Single Post', 'post' => $post]);
});


route::get('authors/{user:username}', function (User $user) {
    // $posts = $user->posts->load('category', 'author');

    return view('blog/index', ['title' => count($user->posts) . 'Articles By' . $user->name, 'posts' => $user->posts]);
});

route::get('categories/{category:slug}', function (Category $category) {
    // $posts = $category->posts->load('category', 'author');

    return view('blog/index', ['title' => 'Articles In' . $category->name, 'posts' => $category->posts]);
});


Route::get('shirts', function () {
    $search = request('search');
    $shirts = Shirt::where('name', 'like', '%' . $search . '%')->get();

    return view('shirt/index', ['title' => 'blog', 'shirts' => $shirts]);
})->name('shirt.index');

Route::get('shirt/{shirt}', function (Shirt $shirt) {
    return view('shirt/shirt', ['title' => 'blog', 'shirt' => $shirt]);
});
