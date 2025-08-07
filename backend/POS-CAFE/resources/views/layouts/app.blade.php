<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Google Font Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- AlpineJS for interactivity -->
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-gray-100">
    {{-- Menambahkan @keydown.escape.window untuk menutup sidebar dengan tombol Esc --}}
    <div x-data="{ sidebarOpen: false }" @keydown.escape.window="sidebarOpen = false" class="flex h-screen bg-gray-100">
        
        <!-- Overlay (HANYA MUNCUL DI MOBILE SAAT SIDEBAR TERBUKA) -->
        <div x-show="sidebarOpen" @click="sidebarOpen = false" class="fixed inset-0 z-20 bg-black bg-opacity-50 lg:hidden" x-cloak></div>

        <!-- Sidebar -->
        <aside
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
            class="fixed inset-y-0 left-0 z-30 w-64 overflow-y-auto transition duration-300 transform bg-blue-800 lg:translate-x-0 lg:static lg:inset-0">
            
            <div class="flex items-center justify-center mt-8">
                <div class="flex items-center">
                    <span class="text-2xl font-semibold text-white">AdminPOS</span>
                </div>
            </div>

            <nav class="mt-10">
                {{-- Link Dashboard --}}
                <a class="flex items-center px-6 py-3 mt-4 transition-colors duration-200 {{ request()->routeIs('dashboard') ? 'text-white bg-blue-700 bg-opacity-25' : 'text-gray-300 hover:bg-blue-700 hover:bg-opacity-25 hover:text-gray-100' }}" href="{{ route('dashboard') }}">
                    <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z" /></svg>
                    <span class="mx-3">Dashboard</span>
                </a>
                
                {{-- Link Manajemen Menu --}}
                <a class="flex items-center px-6 py-3 mt-4 transition-colors duration-200 {{ request()->routeIs('menus.*') ? 'text-white bg-blue-700 bg-opacity-25' : 'text-gray-300 hover:bg-blue-700 hover:bg-opacity-25 hover:text-gray-100' }}" href="{{ route('menus.index') }}">
                    <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" /></svg>
                    <span class="mx-3">Manajemen Menu</span>
                </a>

                {{-- Link Manajemen Kategori --}}
                <a class="flex items-center px-6 py-3 mt-4 transition-colors duration-200 {{ request()->routeIs('categories.*') ? 'text-white bg-blue-700 bg-opacity-25' : 'text-gray-300 hover:bg-blue-700 hover:bg-opacity-25 hover:text-gray-100' }}" href="{{ route('categories.index') }}">
                    <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 005.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 009.568 3z" /><path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6z" /></svg>
                    <span class="mx-3">Manajemen Kategori</span>
                </a>

                {{-- Link Laporan Penjualan --}}
                <a class="flex items-center px-6 py-3 mt-4 transition-colors duration-200 {{ request()->routeIs('reports.*') ? 'text-white bg-blue-700 bg-opacity-25' : 'text-gray-300 hover:bg-blue-700 hover:bg-opacity-25 hover:text-gray-100' }}" href="{{ route('reports.index') }}">
                    <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 3v18h16.5V3H3.75zm8.25 9.75h4.5m-4.5 4.5h4.5m-10.5-4.5h4.5m-4.5 4.5h4.5M3.75 6.75h16.5" /></svg>
                    <span class="mx-3">Laporan Penjualan</span>
                </a>

                {{-- Link Manajemen Pengguna --}}
                <a class="flex items-center px-6 py-3 mt-4 transition-colors duration-200 {{ request()->routeIs('users.*') ? 'text-white bg-blue-700 bg-opacity-25' : 'text-gray-300 hover:bg-blue-700 hover:bg-opacity-25 hover:text-gray-100' }}" href="{{ route('users.index') }}">
                    <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-4.67c.12-.24.232-.483.335-.722M6.75 12.5a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" d="M12.75 12.5a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" d="M18.75 12.5a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                    <span class="mx-3">Manajemen Pengguna</span>
                </a>
            </nav>
        </aside>

        <!-- Main Content -->
        <div class="flex flex-col flex-1">
            <!-- Header -->
            <header class="flex items-center justify-between px-6 py-4 bg-white border-b-2 border-gray-200">
                <div class="flex items-center">
                    <button @click="sidebarOpen = true" class="text-gray-500 focus:outline-none lg:hidden">
                        <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M4 6H20M4 12H20M4 18H11" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </button>
                </div>

                <div class="flex items-center">
                    <div x-data="{ dropdownOpen: false }" class="relative">
                        <button @click="dropdownOpen = ! dropdownOpen" class="relative block overflow-hidden">
                            {{ Auth::user()->name }}
                        </button>
                        
                        <div x-show="dropdownOpen" @click.away="dropdownOpen = false" x-cloak class="absolute right-0 w-48 mt-2 overflow-hidden bg-white rounded-md shadow-lg">
                            <!-- Tombol Logout -->
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <a href="{{ route('logout') }}"
                                   onclick="event.preventDefault(); this.closest('form').submit();"
                                   class="block px-4 py-2 text-sm text-gray-700 hover:bg-blue-500 hover:text-white">
                                    Logout
                                </a>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <main class="flex-1 p-6 overflow-x-hidden overflow-y-auto">
                {{ $slot }}
            </main>
        </div>
    </div>
    @stack('scripts')
</body>
</html>
