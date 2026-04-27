<nav class="bg-white sticky top-0 z-50 shadow-sm border-b border-gray-100">
    <div class="container mx-auto px-6 py-4 flex justify-between items-center">
        
        <div class="flex items-center gap-3">
            <span class="text-3xl">🧁</span>
            <h1 class="text-2xl font-bold text-gray-900">
                Vi's<span class="text-orange-500">Yum</span>
            </h1>
        </div>

        <div class="flex items-center gap-2">
            @php $currentUsername = request('username'); @endphp
            <a href="{{ route('dashboard', ['username' => $currentUsername]) }}" 
               class="px-4 py-2 rounded-lg text-gray-600 hover:bg-orange-50 hover:text-orange-600 {{ request()->routeIs('dashboard') ? 'bg-orange-50 text-orange-600 font-semibold' : '' }}">
               BERANDA
            </a>
            <a href="{{ route('pengelolaan', ['username' => $currentUsername]) }}" 
               class="px-4 py-2 rounded-lg text-gray-600 hover:bg-orange-50 hover:text-orange-600 {{ request()->routeIs('pengelolaan') ? 'bg-orange-50 text-orange-600 font-semibold' : '' }}">
               DAFTAR KUE
            </a>
            <a href="{{ route('profile', ['username' => $currentUsername]) }}" 
               class="px-4 py-2 rounded-lg text-gray-600 hover:bg-orange-50 hover:text-orange-600 {{ request()->routeIs('profile') ? 'bg-orange-50 text-orange-600 font-semibold' : '' }}">
               PROFIL
            </a>
        </div>
    </div>
</nav>