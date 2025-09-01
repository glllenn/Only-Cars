<nav class="fixed top-0 left-0 w-full z-50 bg-transparent">
  <div class="container mx-auto flex items-center justify-between px-6 py-4">
    
    <!-- Logo -->
    <div class="flex items-center space-x-2">
      <img src="img/logocars.png" alt="Logo" class="h-10 w-10">
      <span class="text-white text-sm tracking-wide"><a href='/'>OnlyCars</a></span>
    </div>

    <!-- Menu -->
    <ul class="hidden md:flex space-x-8 text-white text-sm tracking-wide">
      <li><a href="/" class="hover:text-gray-300 transition">Home</a></li>
      <li><a href="events" class="hover:text-gray-300 transition">Events</a></li>
      <li><a href="galleries" class="hover:text-gray-300 transition">Galleries</a></li>
      <li><a href="merchandises" class="hover:text-gray-300 transition">Merchandises</a></li>
    </ul>

    <!-- Search + Options -->
    <div class="flex items-center space-x-3">
      <!-- Search box -->
      <div class="relative">
        <input type="text" placeholder="Search..."
               class="pl-3 pr-9 py-1.5 rounded-full border border-white/40 bg-white/10 backdrop-blur text-white text-sm placeholder-gray-300 focus:outline-none">
        <button class="absolute right-3 top-1/2 -translate-y-1/2 text-white">
          <!-- Heroicons search -->
          <svg xmlns="http://www.w3.org/2000/svg" 
               fill="none" viewBox="0 0 24 24" stroke="currentColor" 
               class="w-4 h-4">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                  d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 1110.5 3a7.5 7.5 0 016.15 13.65z" />
          </svg>
        </button>
      </div>

      <!-- Dropdown Language -->
      <select class="px-2 py-1 rounded-md border border-white/40 bg-white/10 backdrop-blur text-white text-sm">
        <option>ENG</option>
        <option>ID</option>
      </select>

      <!-- Dropdown Currency -->
      <select class="px-2 py-1 rounded-md border border-white/40 bg-white/10 backdrop-blur text-white text-sm">
        <option>USD</option>
        <option>IDR</option>
      </select>
    </div>
  </div>
</nav>
