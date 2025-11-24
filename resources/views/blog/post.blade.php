<x-layout>
    <x-slot:title>Blog</x-slot:title>


    <br>
    <article class="py-3 ">
        <h2 class="mb-3 fw-bold">{{ $post['title'] }}</h2>
        <div>
            by <a style="color: grey" href="/authors/{{ $post->author->username }}">{{ $post->author->name }}</a> in
            <a style="color: grey" href="/categories/{{ $post->category->slug }}">{{ $post->category->name }}</a> |
            {{ $post->created_at->diffForHumans() }}
        </div>
        <p>
            {{ $post['body'] }}
        </p>
        <a style="color:grey" href="/posts">&laquo; Back To Posts</a>
    </article>


</x-layout>
