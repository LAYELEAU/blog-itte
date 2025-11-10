@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Pagination Navigation" class="flex justify-center mt-8 space-x-1">
        {{-- Bouton "Précédent" --}}
        @if ($paginator->onFirstPage())
            <span class="px-3 py-2 bg-gray-200 text-gray-400 rounded-md cursor-not-allowed">
                Précédent
            </span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}#other-posts" class="px-3 py-2 bg-[#203c89] text-white rounded-md hover:bg-[#DED605] hover:text-[#203c89] transition">
                Précédent
            </a>
        @endif

        {{-- Liens de pages --}}
        @foreach ($elements as $element)
            @if (is_string($element))
                <span class="px-3 py-2 text-gray-500">...</span>
            @endif

            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span class="px-3 py-2 bg-[#DED605] text-[#203c89] font-bold rounded-md">
                            {{ $page }}
                        </span>
                    @else
                        <a href="{{ $url }}#other-posts" class="px-3 py-2 bg-white border border-gray-300 text-gray-700 rounded-md hover:bg-[#203c89] hover:text-white transition">
                            {{ $page }}
                        </a>
                    @endif
                @endforeach
            @endif
        @endforeach

        {{-- Bouton "Suivant" --}}
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}#other-posts" class="px-3 py-2 bg-[#203c89] text-white rounded-md hover:bg-[#DED605] hover:text-[#203c89] transition">
                Suivant
            </a>
        @else
            <span class="px-3 py-2 bg-gray-200 text-gray-400 rounded-md cursor-not-allowed">
                Suivant
            </span>
        @endif
    </nav>
@endif
