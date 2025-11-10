<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Mon Blog')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free/css/all.min.css">
</head>
<body class="bg-gray-100 text-gray-900">
<nav class="bg-white shadow">
  <div class="max-w-6xl mx-auto px-4">
    <div class="flex items-center lg:justify-start gap-16 justify-between h-16">
      <!-- Logo -->
      <div class="flex items-center">
        <a href="{{ route('home') }}" class="flex items-center">
          <img src="{{ asset('images/logo-itte.png') }}" alt="Mon Blog" class="h-12 w-12 mr-2">
         
        </a>
      </div>

      <!-- Desktop links -->
      <div class="hidden md:flex md:items-center md:space-x-2">


        <!-- Categories dropdown (desktop) -->
        <div class="relative" id="categoriesDesktop">
          <button id="categoriesBtnDesktop" class="inline-flex items-center px-4 py-2 bg-white rounded-md text-gray-700 hover:bg-gray-50 focus:outline-none" aria-expanded="false">
            <i class="fas fa-tags mr-2 text-[#083D7F]" aria-hidden="true"></i>
            <span>Catégories</span>
            <svg class="ml-2 h-4 w-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
          </button>

          <div id="categoriesMenuDesktop" class="hidden absolute left-0 mt-2 w-60 bg-white border rounded-md shadow-lg z-50">
            <div class="py-1">
              @if(!empty($categories) && $categories->count())
                @foreach($categories as $category)
                  <a href="{{ route('categories.show', $category->slug ?? $category->id) }}" class="block px-4 py-2 text-sm text-[#083D7F] hover:bg-[#083D7F] hover:text-white">{{ $category->name }}</a>
                @endforeach
              @else
                <span class="block px-4 py-2 text-sm text-gray-500">Aucune catégorie</span>
              @endif
            </div>
          </div>
        </div>

       
        <a href="" class="inline-flex items-center px-4 py-2 bg-white rounded-md text-gray-700 hover:bg-gray-50">
            <i class="fas fa-id-card mr-2 text-[#083D7F]" aria-hidden="true"></i>
            Formation
          </a>
          <a href="{{ route('posts.index') }}" class="inline-flex items-center px-4 py-2 bg-white rounded-md text-gray-700 hover:bg-gray-50">
            <i class="fas fa-users mr-2 text-[#083D7F]" aria-hidden="true"></i>
            team building
          </a>

        <a href="" class="inline-flex items-center px-4 py-2 bg-white rounded-md text-gray-700 hover:bg-gray-50">
          <i class="fas fa-envelope mr-2 text-[#083D7F]" aria-hidden="true"></i>
          Contact
        </a>
      </div>

      <!-- Mobile menu button -->
      <div class="md:hidden flex items-center">
        <button id="mobileMenuBtn" class="inline-flex items-center justify-center p-2 rounded-md text-gray-600 hover:bg-gray-100 focus:outline-none" aria-expanded="false">
          <svg id="hamburgerIcon" class="block h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
          </svg>
          <svg id="closeIcon" class="hidden h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
          </svg>
        </button>
      </div>
    </div>

    <!-- Mobile menu -->
    <div id="mobileMenu" class="md:hidden hidden pb-4">
    

        <!-- Mobile categories collapsible -->
        <div class="border-t border-gray-100 pt-2">
          <button id="categoriesBtnMobile" class="w-full flex items-center justify-between px-3 py-2 rounded-md text-gray-700 hover:bg-gray-50 focus:outline-none">
            <span class="flex items-center"><i class="fas fa-tags mr-3 text-[#083D7F]"></i> Catégories</span>
            <svg id="catChevronMobile" class="h-4 w-4 text-gray-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
            </svg>
          </button>

          <div id="categoriesMenuMobile" class="hidden mt-2 space-y-1 px-2">
            @if(!empty($categories) && $categories->count())
              @foreach($categories as $category)
                <a href="{{ route('categories.show', $category->slug ?? $category->id) }}" class="block px-3 py-2 rounded-md text-sm text-[#083D7F] hover:bg-[#083D7F] hover:text-white">{{ $category->name }}</a>
              @endforeach
            @else
              <span class="block px-3 py-2 text-sm text-gray-500">Aucune catégorie</span>
            @endif
          </div>
        </div>

        <a href="{{ route('posts.index') }}" class="flex items-center px-3 py-2 rounded-md text-gray-700 hover:bg-gray-50">
        
           <i class="fas fa-id-card mr-3 text-[#083D7F]" aria-hidden="true"></i>
            Formation
        </a>
          <a href="{{ route('posts.index') }}" class="flex items-center px-3 py-2 rounded-md text-gray-700 hover:bg-gray-50">
        
            <i class="fas fa-users mr-2 text-[#083D7F]" aria-hidden="true"></i>
            team building
        </a>

        <a href="" class="flex items-center px-3 py-2 rounded-md text-gray-700 hover:bg-gray-50">
          <i class="fas fa-envelope mr-3 text-[#083D7F]"></i> Contact
        </a>
      </div>
    </div>
  </div>
</nav>

<main class="max-w-7xl mx-auto px-4 ">
    @yield('content')
</main>

<footer class="bg-gray-900 text-white py-4 text-center">
    <small>&copy; {{ date('Y') }} Mon Blog - Tous droits réservés</small>
</footer>

<script>
  (function(){
    // Mobile menu toggle
    const mobileBtn = document.getElementById('mobileMenuBtn')
    const mobileMenu = document.getElementById('mobileMenu')
    const hamburgerIcon = document.getElementById('hamburgerIcon')
    const closeIcon = document.getElementById('closeIcon')

    if(mobileBtn && mobileMenu){
      mobileBtn.addEventListener('click', function(e){
        const open = mobileMenu.classList.toggle('hidden') === false
        mobileBtn.setAttribute('aria-expanded', open ? 'true' : 'false')
        hamburgerIcon.classList.toggle('hidden')
        closeIcon.classList.toggle('hidden')
      })
    }

    // Desktop categories dropdown
    const catBtnDesktop = document.getElementById('categoriesBtnDesktop')
    const catMenuDesktop = document.getElementById('categoriesMenuDesktop')
    if(catBtnDesktop && catMenuDesktop){
      catBtnDesktop.addEventListener('click', function(e){
        e.stopPropagation()
        catMenuDesktop.classList.toggle('hidden')
        catBtnDesktop.setAttribute('aria-expanded', catMenuDesktop.classList.contains('hidden') ? 'false' : 'true')
      })
    }

    // Mobile categories collapse
    const catBtnMobile = document.getElementById('categoriesBtnMobile')
    const catMenuMobile = document.getElementById('categoriesMenuMobile')
    const catChevronMobile = document.getElementById('catChevronMobile')
    if(catBtnMobile && catMenuMobile){
      catBtnMobile.addEventListener('click', function(e){
        e.stopPropagation()
        const opened = catMenuMobile.classList.toggle('hidden') === false
        catBtnMobile.setAttribute('aria-expanded', opened ? 'true' : 'false')
        if(catChevronMobile) catChevronMobile.classList.toggle('transform', opened)
        if(catChevronMobile) catChevronMobile.classList.toggle('rotate-180', opened)
      })
    }

    // Close desktop dropdown on outside click / ESC
    document.addEventListener('click', function(){
      if(catMenuDesktop && !catMenuDesktop.classList.contains('hidden')){
        catMenuDesktop.classList.add('hidden')
        if(catBtnDesktop) catBtnDesktop.setAttribute('aria-expanded','false')
      }
    })
    document.addEventListener('keydown', function(e){
      if(e.key === 'Escape'){
        if(catMenuDesktop) catMenuDesktop.classList.add('hidden')
        if(catBtnDesktop) catBtnDesktop.setAttribute('aria-expanded','false')
        if(mobileMenu) mobileMenu.classList.add('hidden')
        if(mobileBtn) mobileBtn.setAttribute('aria-expanded','false')
      }
    })

  })();
</script>

</body>
</html>