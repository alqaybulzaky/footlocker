<x-layout>
    <x-slot:title>Blog</x-slot:title>


        <br>
        <article class="py-3 ">
            <h2 class="mb-3 fw-bold">{{ $shirt['title'] }}</h2>
            <div>
                <a style="color: grey" href="#">{{ $shirt['author'] }}</a> | {{ $shirt->created_at->diffForHumans() }}
            </div>
            <p>
                {{ $shirt['body'] }}
            </p>
            <a style="color: grey" href="/shirts/{{ $shirt['slug']}}">&laquo; Back To Posts</a>
        </article>


</x-layout>
