<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Unit Gakkum Satlantas Polres Bogor')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full flex flex-col bg-[#C0C0C0] text-[#1A1A1A] antialiased overflow-x-hidden" x-data="{ mobileOpen: false }">
    <a href="#main-content"
       class="sr-only focus:not-sr-only focus:fixed focus:top-2 focus:left-2 focus:z-50 focus:px-4 focus:py-2 focus:bg-[#0B1F3A] focus:text-white focus:rounded-[8px]">
        Lewati ke konten utama
    </a>

    <header class="font-ui-arial bg-[#FFFFE0] border-b border-[#D9D9B8] sticky top-0 z-40">
        <div class="max-w-[1200px] mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-4">
            <a href="{{ url('/') }}" class="flex items-center gap-3 min-h-[44px]">
                <x-logo size="md" />
                <div class="leading-tight">
                    <span class="block text-[14px] font-bold text-[#0B1F3A]">SATLANTAS POLRES BOGOR</span>
                    <span class="block text-[12px] text-[#5B6470]">Unit Gakkum &mdash; Surat Keterangan STNK Hilang</span>
                </div>
            </a>

            <nav aria-label="Navigasi Publik" class="hidden md:flex items-center gap-2">
                <a href="{{ url('/') }}"
                   class="min-h-[40px] px-3.5 inline-flex items-center text-[14px] font-bold rounded-[8px] transition {{ request()->is('/') ? 'bg-[#0B1F3A] text-white' : 'text-[#0B1F3A] hover:bg-[#0B1F3A]/10 active:bg-[#0B1F3A] active:text-white' }}">
                    Beranda
                </a>
                @auth
                    <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('user.dashboard') }}"
                       class="min-h-[40px] px-4 inline-flex items-center text-[14px] font-bold rounded-[8px] bg-[#0B1F3A] text-white hover:bg-[#132E54] active:bg-[#0B1F3A] transition">
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       class="min-h-[40px] px-4 inline-flex items-center text-[14px] font-bold rounded-[8px] border border-[#0B1F3A] {{ request()->routeIs('login') ? 'bg-[#0B1F3A] text-white' : 'bg-white text-[#0B1F3A] hover:bg-[#0B1F3A]/10 active:bg-[#0B1F3A] active:text-white' }} transition">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}"
                       class="min-h-[40px] px-4 inline-flex items-center text-[14px] font-bold rounded-[8px] bg-[#0B1F3A] text-white hover:bg-[#132E54] active:bg-[#0B1F3A] transition">
                        Daftar
                    </a>
                @endauth
            </nav>

            <button type="button"
                    @click="mobileOpen = !mobileOpen"
                    :aria-expanded="mobileOpen.toString()"
                    aria-controls="public-mobile-drawer"
                    aria-label="Buka menu navigasi"
                    class="md:hidden min-h-[40px] min-w-[40px] inline-flex items-center justify-center rounded-[8px] border border-[#0B1F3A]/30 bg-white text-[#0B1F3A] active:bg-[#0B1F3A] active:text-white">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
        </div>

        <div id="public-mobile-drawer"
             x-show="mobileOpen"
             x-cloak
             class="md:hidden border-t border-[#D9D9B8] bg-[#FFFFE0] px-4 py-3 space-y-2">
            <a href="{{ url('/') }}" class="block min-h-[44px] px-3 py-2.5 rounded-[8px] text-[15px] font-bold {{ request()->is('/') ? 'bg-[#0B1F3A] text-white' : 'text-[#0B1F3A] hover:bg-[#0B1F3A]/10 active:bg-[#0B1F3A] active:text-white' }}">Beranda</a>
            @auth
                <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('user.dashboard') }}"
                   class="block min-h-[44px] px-3 py-2.5 rounded-[8px] text-[15px] font-bold bg-[#0B1F3A] text-white">Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="block min-h-[44px] px-3 py-2.5 rounded-[8px] text-[15px] font-bold text-[#0B1F3A] border border-[#0B1F3A] bg-white active:bg-[#0B1F3A] active:text-white text-center">Masuk</a>
                <a href="{{ route('register') }}" class="block min-h-[44px] px-3 py-2.5 rounded-[8px] text-[15px] font-bold bg-[#0B1F3A] text-white text-center">Daftar</a>
            @endauth
        </div>
    </header>

    <main id="main-content" class="flex-1 w-full max-w-[1200px] mx-auto px-4 sm:px-6 py-8">
        @yield('content')
    </main>

    <footer class="font-ui-arial bg-[#0B1F3A] text-white border-t border-[#C9A227]/40 mt-auto">
        <div class="max-w-[1200px] mx-auto px-4 sm:px-6 py-8 flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
            <div class="flex items-center gap-3">
                <x-logo size="md" />
                <div class="space-y-0.5">
                    <p class="text-[14px] font-bold">Unit Gakkum, Satuan Lalu Lintas, Polres Bogor</p>
                    <p class="text-[13px] text-white/80">Layanan Penerbitan Surat Keterangan Tidak Terdaftar Register Kecelakaan Lalu Lintas</p>
                </div>
            </div>
            <p class="text-[13px] text-white/75">
                &copy; {{ date('Y') }} Satlantas Polres Bogor. Seluruh hak dilindungi.
            </p>
        </div>
    </footer>

    <x-toast />
</body>
</html>
