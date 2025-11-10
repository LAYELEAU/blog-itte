@extends('layouts.app')
@section('title', $category->name)
@section('content')
<section class="max-w-6xl mx-auto py-16">
     <h1 class="mb-6 text-2xl font-bold">Articles dans la catégorie : {{ $category->name }}</h1>

    @if ($posts->isEmpty())
        <p class="text-gray-700">Aucun article trouvé dans cette catégorie.</p>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($posts as $post)
                <article class="bg-white rounded-lg shadow hover:shadow-lg overflow-hidden flex flex-row items-center p-4 transition">
                    @if($post->image)
                        <a href="{{ route('posts.show', $post->slug) }}" class="flex-shrink-0">
                            <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}"
                                 class="w-16 h-16 rounded-lg object-cover">
                        </a>
                    @endif

                    <div class="ml-4 flex-1">
                        <p class="text-xs text-gray-500 mb-3  w-max uppercase">
                            {{ $post->category->name ?? 'Non classé' }}
                        </p>

                        <h3 class="text-sm font-bold leading-tight mb-1">
                            <a href="{{ route('posts.show', $post->slug) }}" class="text-[#203c89] hover:text-[#DED605]">
                                {{ $post->title }}
                            </a>
                        </h3>
                        <p class="text-sm text-gray-700 py-2">{{ Str::limit(strip_tags($post->content), 100) }}</p>

                        <p class="text-xs text-gray-500">
                            {{ $post->published_at ? $post->published_at->format('d M Y') : $post->created_at->format('d M Y') }}
                        </p>
                    </div>
                </article>
            @endforeach
        </div>

     
    @endif
</section>
   
@endsection