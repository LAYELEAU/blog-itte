@extends('layouts.app')

@section('content')

<section class="max-w-6xl mx-auto py-16 flex lg:flex-row  flex-col-reverse gap-8 ">


<div class=" lg:w-1/3 w-full  h-full mx-auto p-4 bg-white rounded-lg shadow-md flex flex-col items-center">
    <img src="{{ asset('images/logo-itte.png') }}" alt="logo ITTE" class="mb-6 w-32 h-32 rounded-lg object-contain">
    
    <h2 class="text-xl font-semibold mb-6 text-[#083D7F] border-b-2 border-[#DED605] pb-2 text-center">
        Articles récents
    </h2>

    <ul class="w-full space-y-4">
        @foreach ($latestPosts as $recent)
            <li>
                <a href="{{ route('posts.show', $recent->slug ?? $recent->id) }}" 
                   class="flex items-center gap-4 hover:bg-gray-50 rounded-lg p-2 transition">
                   
                    @if ($recent->image)
                        <img src="{{ asset('storage/' . $recent->image) }}" 
                             alt="{{ $recent->title }}" 
                             class="w-16 h-16 object-cover rounded-md shadow-sm">
                    @else
                        <div class="w-16 h-16 bg-gray-200 rounded-md flex items-center justify-center text-gray-400 text-xs">
                            No image
                        </div>
                    @endif

                    <div class="flex-1">
                        <h3 class="text-sm font-semibold text-[#203c89] hover:text-[#DED605] leading-tight">
                            {{ $recent->title }}
                        </h3>
                        <p class="text-xs text-gray-600 mt-1">
                            Publié le : {{ $recent->published_at ? $recent->published_at->format('d M Y') : $recent->created_at->format('d M Y') }}
                        </p>
                    </div>
                </a>
            </li>
        @endforeach
    </ul>
</div>


<div class=" mx-auto py-8 px-4 bg-white rounded-lg shadow-md lg:w-2/3 w-full">
        <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}" class="mb-4 w-full h-80 object-cover rounded-lg">
        <h1 class="mb-4 text-2xl font-bold text-[#083D7F]  ">{{ $post->title }}</h1>
        <div class="mb-6 p-4 border rounded-lg">
            <p class="text-gray-700 mb-4">{!! $post->content !!}</p>
        </div>
         <hr class="my-6">
         <h2 class="text-lg font-semibold mb-3">Commentaires</h2>

        <div class="space-y-4 mb-6">
            @foreach ($post->comments as $comment)
                @if ($comment->is_approved)
                    <div class="border rounded p-4">
                        <div class="flex items-center justify-between mb-2">
                            <strong class="text-gray-800">{{ $comment->name }}</strong>
                            <span class="text-sm text-gray-500">{{ $comment->created_at->format('d/m/Y') }}</span>
                        </div>
                        <p class="text-gray-700">{{ $comment->content }}</p>
                    </div>
                @endif
            @endforeach
        </div>

        <hr class="my-6">

        <h3 class="text-lg font-semibold mb-3">Laisser un commentaire</h3>

        <form action="{{ route('comments.store', $post->slug) }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nom</label>
                <input type="text" name="name" required
                       class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-[#203c89]">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                <input type="email" name="email" required
                       class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-[#203c89]">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Commentaire</label>
                <textarea name="content" rows="4" required
                          class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-[#203c89]"></textarea>
            </div>

            <div>
                <button type="submit" class="inline-flex items-center px-4 py-2 bg-[#203c89] hover:bg-[#172d63] text-white rounded">
                    Envoyer
                </button>
            </div>
        </form>
        
        </div>
        


</div>


</section>


    

@endsection
