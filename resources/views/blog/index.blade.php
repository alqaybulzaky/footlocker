<x-layout>
    <x-slot:title>Blog</x-slot:title>

    @foreach ($posts as $post)
        <br>
        <article class="py-3 ">
            <h2 class="mb-3 fw-bold">{{ $post['title'] }}</h2>
            <div>
                by <a style="color: grey" href="/authors/{{ $post->author->username }}">{{ $post->author->name }}</a> in
                <a style="color: grey" href="/categories/{{ $post->category->slug }}">{{ $post->category->name }}</a> |
                {{ $post->created_at->diffForHumans() }}
            </div>
            <p>
                {{ Str::limit($post['body'], 200) }}
            </p>
            <a style="color: grey" href="/post/{{ $post['slug'] }}">Read More &raquo;</a>
            <hr>
        </article>
    @endforeach

</x-layout>
