@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="max-w-3xl mx-auto py-16 text-center">
        <h1 class="text-4xl sm:text-5xl font-extrabold text-[#083D7F] leading-tight">
          Découvrir rapidement<span class="text-[#DED605]"> — Notre Blog</span>
        </h1>
        <p class="mt-4 text-gray-600 max-w-2xl">
          Des articles courtes et concrètes pour monter en compétence sur le recrutement, la formation et plus encore.
        </p>

        <form action="" method="GET" class="mt-6 flex gap-2">
          <input name="q" type="search" placeholder="Rechercher une article, un sujet..." class="w-full rounded-md border border-gray-200 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-indigo-400" />
          <button type="submit" class="bg-[#083D7F] text-white px-4 py-3 rounded-md hover:bg-[#083D7F]"> Rechercher</button>
        </form>

        <div class="mt-6 flex gap-3 text-sm text-gray-500">
          <span class="inline-flex items-center gap-2">
            <svg class="w-4 h-4 text-[#083D7F]" fill="currentColor" viewBox="0 0 20 20"><path d="M2 10a8 8 0 1116 0A8 8 0 012 10z"/></svg>
            Nouvelles articles chaque semaine
          </span>
            <span class="inline-flex items-center gap-2">
                <svg class="w-4 h-4 text-[#083D7F]" fill="currentColor" viewBox="0 0 20 20"><path d="M2 10a8 8 0 1116 0A8 8 0 012 10z"/></svg>
                Conseils pratiques et concrets
            </span>
        </div>
      </div>
    </div>

<section class="max-w-8xl mx-auto ">
  <div class="pb-6 text-center">
    <h2 class="text-2xl font-semibold text-[#083D7F] mb-4">Explorer par Catégories</h2>
  </div>

  @php
    $all = collect($categories ?? []);
    $cards = $all->take(8);               // on affiche max 8 cartes
    $missing = 8 - $cards->count();       // placeholders si < 8
  @endphp

  <div class="max-w-8xl mx-auto px-4 pb-12 grid  grid-cols-2 md:grid-cols-4 lg:grid-cols-8">   
    {{-- boucle catégories réelles --}}
    @foreach($cards as $category)
      <a href="{{ route('categories.show', $category->slug ?? $category->id) }}"
         class="flex flex-col items-center justify-between p-6 bg-white rounded-lg shadow hover:shadow-2xl transition text-center">

         <div class="">
          <img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->name }}" class="h-14 w-14 mb-4 object-cover rounded-lg">
        </div>
        <div class="w-full">
          <h3 class="text-md text-[#083D7F] ">{{ $category->name }}</h3>
        </div>

        {{-- icône en bas --}}
        
      </a>
    @endforeach

    {{-- placeholders pour compléter jusqu'à 8 --}}
    @for($i = 0; $i < $missing; $i++)
      <div class="flex flex-col items-center justify-between p-6 bg-white rounded-lg border border-dashed border-gray-200 text-center text-gray-400">
        <div class="w-full">
          <h3 class="text-lg font-medium mb-4">Catégorie</h3>
        </div>
        <div class="mt-4">
          <svg class="w-8 h-8 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M7 7h10M7 12h8m-8 5h6M4 6v12a2 2 0 002 2h12a2 2 0 002-2V6"/>
          </svg>
        </div>
      </div>
    @endfor
  </div>
</section>

{{-- SECTION 1 : Liste des derniers articles --}}
<section class="mx-auto max-w-7xl px-4  py-12 space-y-10">
    <div class="space-y-8">
        @foreach ($latestPosts as $post)
            <article class="bg-white rounded-lg shadow hover:shadow-lg transition flex flex-col md:flex-row overflow-hidden">
                {{-- Image --}}
                @if($post->image)
                    <a href="{{ route('posts.show', $post->slug) }}" class="md:w-1/3 w-full h-56 md:h-auto">
                        <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}"
                             class="w-full h-full object-cover">
                    </a>
                @endif

                {{-- Contenu --}}
                <div class="flex-1 p-6 flex flex-col justify-between">
                    <div>
                        <p class="text-xs text-[#083D7F] mb-3 rounded-full px-3 py-1 bg-[#DED605] w-max uppercase font-bold">
                            {{ $post->category->name ?? 'Non classé' }}
                        </p>

                        <h3 class="text-2xl md:text-3xl font-bold mb-4 leading-snug">
                            <a href="{{ route('posts.show', $post->slug) }}" class="text-[#203c89] hover:text-[#DED605]">
                                {{ $post->title }}
                            </a>
                        </h3>
                        <p class="text-xs md:text-sm text-gray-500 mb-4 font-medium">
                            Publié le {{ $post->published_at ? $post->published_at->format('d M Y') : $post->created_at->format('d M Y') }}
                        </p>

                        <p class="text-gray-700 text-sm md:text-base mb-4">
                            {!! Str::limit(strip_tags($post->content), 200) !!}
                        </p>

                     
                    </div>

                    {{-- Tags --}}
                    <div class="flex flex-wrap gap-2 mb-4">
                        @foreach($post->tags as $tag)
                            <span class="inline-block bg-[#203c89] text-[#DED605] rounded-md px-2 py-1 text-xs md:text-sm font-semibold">
                                {{ $tag->name }}
                            </span>
                        @endforeach
                    </div>

                    {{-- Lien --}}
                    <a href="{{ route('posts.show', $post->slug) }}" class="text-[#203c89] font-semibold hover:underline">
                        Lire la suite
                    </a>
                </div>
            </article>
        @endforeach
    </div>
</section>



{{-- SECTION 2 : Carte en vedette + 4 petites cartes --}}
<section class="max-w-7xl mx-auto  px-4">
    @php
        // On suppose que $latestPosts est une collection de posts déjà passée à la vue
        $featured = $latestPosts->first(); // le tout dernier article
        $latetPosts = $latestPosts->slice(1, 4); // les autres articles, sans le featured
    @endphp

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        {{-- Carte verticale (featured) --}}
        <div class="md:col-span-1">
            @if($featured)
                <article class="bg-white rounded-lg shadow hover:shadow-lg overflow-hidden flex flex-col h-full items-center py-12">
                    @if($featured->image)
                        <a href="{{ route('posts.show', $featured->slug) }}">
                            <img src="{{ asset('storage/' . $featured->image) }}" alt="{{ $featured->title }}"
                                 class=" w-40 h-40 rounded-lg object-cover">
                        </a>
                    @endif

                    <div class="p-6 flex flex-col flex-1 items-center text-center">
                        <p class="text-sm text-gray-500 mb-3  w-max uppercase">
                            {{ $featured->category->name ?? 'Non classé' }}
                        </p>

                        <h3 class="text-md md:text-xl font-bold mb-3 leading-tight">
                            <a href="{{ route('posts.show', $featured->slug) }}" class="text-[#203c89] hover:text-[#DED605]">
                                {{ $featured->title }}
                            </a>
                        </h3>

                      

                        <p class="text-gray-700 text-sm flex-1 mb-4">
                            {!! Str::limit(strip_tags($featured->content), 180) !!}
                        </p>
                          <p class="text-sm text-gray-500 mb-3">
                            Publié le {{ $featured->published_at ? $featured->published_at->format('d M Y') : $featured->created_at->format('d M Y') }}
                        </p>

                        
                    </div>
                </article>
            @else
                <div class="h-full bg-white rounded-lg border border-dashed border-gray-200 p-6 text-gray-400 flex items-center justify-center text-center">
                    Aucun article en avant pour le moment.
                </div>
            @endif
        </div>

        {{-- Grille de 4 petites cartes --}}
        <div class="md:col-span-2 grid grid-cols-1 sm:grid-cols-2 gap-4">
            @forelse($featuredPosts as $post)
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
            @empty
                @for($i = 0; $i < 4; $i++)
                    <div class="bg-white rounded-lg border border-dashed border-gray-200 p-6 text-gray-400 text-center">
                        Placeholder
                    </div>
                @endfor
            @endforelse
        </div>
    </div>
</section>
<section class="max-w-7xl mx-auto px-4 py-4 " id="other-posts">
  

    <div class="grid gap-4 md:grid-cols-3">
        @foreach($otherPosts as $post)
<article class="bg-white rounded-lg shadow hover:shadow-lg overflow-hidden flex flex-row items-center p-4 py-16 transition">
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

                        <p class="text-xs text-gray-500">
                            {{ $post->published_at ? $post->published_at->format('d M Y') : $post->created_at->format('d M Y') }}
                        </p>
                    </div>
                </article>
        @endforeach
    </div>

    <!-- Pagination dynamique -->
    <div class="mt-8 flex justify-center">
        {{ $otherPosts->links('pagination::tailwind') }}
    </div>
</section>


@endsection