<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Portal Pemohon - Satlantas Polres Bogor')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full flex flex-col bg-[#C0C0C0] text-[#1A1A1A] antialiased overflow-x-hidden" x-data="{ mobileOpen: false }">
    <a href="#main-content"
       class="sr-only focus:not-sr-only focus:fixed focus:top-2 focus:left-2 focus:z-50 focus:px-4 focus:py-2 focus:bg-[#0B1F3A] focus:text-white focus:rounded-[8px]">
        Lewati ke konten utama
    </a>

    <header class="font-ui-arial bg-[#FFFFE0] border-b border-[#D9D9B8] sticky top-0 z-40">
        <div class="max-w-[1200px] mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-4">
            <a href="{{ route('user.dashboard') }}" class="flex items-center gap-3 min-h-[44px]">
                <x-logo size="md" />
                <div class="leading-tight">
                    <span class="block text-[14px] font-bold text-[#0B1F3A]">UNIT GAKKUM POLRES BOGOR</span>
                    <span class="block text-[12px] text-[#5B6470]">Portal Pemohon</span>
                </div>
            </a>

            <nav aria-label="Navigasi Pemohon" class="hidden md:flex items-center gap-1.5">
                <a href="{{ route('user.dashboard') }}"
                   class="min-h-[40px] px-3.5 inline-flex items-center rounded-[8px] text-[14px] font-bold transition {{ request()->routeIs('user.dashboard') ? 'bg-[#0B1F3A] text-white' : 'text-[#0B1F3A] hover:bg-[#0B1F3A]/10 active:bg-[#0B1F3A] active:text-white' }}">
                    Dashboard
                </a>
                <a href="{{ route('user.pengajuan.index') }}"
                   class="min-h-[40px] px-3.5 inline-flex items-center rounded-[8px] text-[14px] font-bold transition {{ request()->routeIs('user.pengajuan.*') ? 'bg-[#0B1F3A] text-white' : 'text-[#0B1F3A] hover:bg-[#0B1F3A]/10 active:bg-[#0B1F3A] active:text-white' }}">
                    Pengajuan
                </a>
                <a href="{{ route('user.surat.index') }}"
                   class="min-h-[40px] px-3.5 inline-flex items-center rounded-[8px] text-[14px] font-bold transition {{ request()->routeIs('user.surat.*') ? 'bg-[#0B1F3A] text-white' : 'text-[#0B1F3A] hover:bg-[#0B1F3A]/10 active:bg-[#0B1F3A] active:text-white' }}">
                    Surat Terbit
                </a>
                <a href="{{ route('user.profile.edit') }}"
                   class="min-h-[40px] px-3.5 inline-flex items-center rounded-[8px] text-[14px] font-bold transition {{ request()->routeIs('user.profile.*') || request()->routeIs('2fa.*') ? 'bg-[#0B1F3A] text-white' : 'text-[#0B1F3A] hover:bg-[#0B1F3A]/10 active:bg-[#0B1F3A] active:text-white' }}">
                    Profil
                </a>
                <form method="POST" action="{{ route('logout') }}" class="ml-2">
                    @csrf
                    <button type="submit"
                            class="min-h-[40px] px-3.5 inline-flex items-center rounded-[8px] bg-[#B42318] hover:bg-[#911C13] active:bg-[#0B1F3A] text-[14px] font-bold text-white transition">
                        Keluar
                    </button>
                </form>
            </nav>

            <button type="button"
                    @click="mobileOpen = !mobileOpen"
                    :aria-expanded="mobileOpen.toString()"
                    aria-controls="pemohon-mobile-drawer"
                    aria-label="Buka menu navigasi"
                    class="md:hidden min-h-[40px] min-w-[40px] inline-flex items-center justify-center rounded-[8px] border border-[#0B1F3A]/30 bg-white text-[#0B1F3A] active:bg-[#0B1F3A] active:text-white">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
        </div>

        <div id="pemohon-mobile-drawer"
             x-show="mobileOpen"
             x-cloak
             class="md:hidden border-t border-[#D9D9B8] bg-[#FFFFE0] px-4 py-3 space-y-2">
            <p class="text-[13px] font-bold text-[#0B1F3A] px-3">{{ auth()->user()->name }}</p>
            <a href="{{ route('user.dashboard') }}" class="block min-h-[44px] px-3 py-2.5 rounded-[8px] text-[15px] font-bold {{ request()->routeIs('user.dashboard') ? 'bg-[#0B1F3A] text-white' : 'text-[#0B1F3A] hover:bg-[#0B1F3A]/10 active:bg-[#0B1F3A] active:text-white' }}">Dashboard</a>
            <a href="{{ route('user.pengajuan.index') }}" class="block min-h-[44px] px-3 py-2.5 rounded-[8px] text-[15px] font-bold {{ request()->routeIs('user.pengajuan.*') ? 'bg-[#0B1F3A] text-white' : 'text-[#0B1F3A] hover:bg-[#0B1F3A]/10 active:bg-[#0B1F3A] active:text-white' }}">Pengajuan</a>
            <a href="{{ route('user.surat.index') }}" class="block min-h-[44px] px-3 py-2.5 rounded-[8px] text-[15px] font-bold {{ request()->routeIs('user.surat.*') ? 'bg-[#0B1F3A] text-white' : 'text-[#0B1F3A] hover:bg-[#0B1F3A]/10 active:bg-[#0B1F3A] active:text-white' }}">Surat Terbit</a>
            <a href="{{ route('user.profile.edit') }}" class="block min-h-[44px] px-3 py-2.5 rounded-[8px] text-[15px] font-bold {{ request()->routeIs('user.profile.*') || request()->routeIs('2fa.*') ? 'bg-[#0B1F3A] text-white' : 'text-[#0B1F3A] hover:bg-[#0B1F3A]/10 active:bg-[#0B1F3A] active:text-white' }}">Profil</a>
            <form method="POST" action="{{ route('logout') }}" class="pt-2 border-t border-[#D9D9B8]">
                @csrf
                <button type="submit" class="w-full text-left min-h-[44px] px-3 py-2.5 rounded-[8px] text-[15px] font-bold bg-[#B42318] text-white active:bg-[#0B1F3A]">
                    Keluar
                </button>
            </form>
        </div>
    </header>

    <main id="main-content" class="flex-1 w-full max-w-[1200px] mx-auto px-4 sm:px-6 py-8">
        @yield('content')
    </main>

    <footer class="font-ui-arial bg-white border-t border-[#E5E7EB] mt-auto">
        <div class="max-w-[1200px] mx-auto px-4 sm:px-6 py-5 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 text-[13px] text-[#5B6470]">
            <div class="flex items-center gap-2.5">
                <x-logo size="sm" />
                <span>Unit Gakkum Satlantas Polres Bogor</span>
            </div>
            <span>&copy; {{ date('Y') }} Kepolisian Negara Republik Indonesia</span>
        </div>
    </footer>

    <x-toast />
</body>
</html>
