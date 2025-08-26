<div>
    @if ($posts->count())
        <div class="grid md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 px-20">
            @foreach ($posts as $post )
                <div class="">
                    <a href="{{route('posts.show',[
                        'post'=>$post,
                        'user'=>$post->user
                    ])}}">
                        <img src="{{ asset('uploads') . '/' .$post->imagen}}" alt="Imagen del Post {{$post->titulo}}">
                    </a>
                </div>
            @endforeach
        </div>

        <div class="my-10">
            {{$posts->links()}}
        </div>
    @else
        <p class="text-center">No hay post, Sigue a alguien para poder mostrar sus posts</p>
    @endif

    {{-- @forelse ($posts as $post )
        <h1>{{$post->titulo}}</h1>
    @empty
        <p>No hay post</p>
    @endforelse --}}
</div>