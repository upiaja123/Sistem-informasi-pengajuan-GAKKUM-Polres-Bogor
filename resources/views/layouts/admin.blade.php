<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Unit Gakkum - Satlantas Polres Bogor')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full bg-[#C0C0C0] text-[#1A1A1A] antialiased" x-data="{ drawerOpen: false }">
    <a href="#main-content"
       class="sr-only focus:not-sr-only focus:fixed focus:top-2 focus:left-2 focus:z-50 focus:px-4 focus:py-2 focus:bg-[#0B1F3A] focus:text-white focus:rounded-[8px]">
        Lewati ke konten utama
    </a>

    <div class="min-h-screen lg:h-screen lg:overflow-hidden flex">
        {{-- Desktop Sidebar --}}
        <aside aria-label="Navigasi Admin" class="font-ui-arial hidden lg:flex lg:flex-col lg:w-64 lg:h-screen lg:overflow-hidden bg-[#0B1F3A] text-white shrink-0 border-r border-[#071529]">
            <div class="p-5 border-b border-white/15 flex items-center gap-3 shrink-0">
                <x-logo size="md" />
                <div class="leading-tight">
                    <span class="block text-[13px] font-bold text-[#C9A227]">UNIT GAKKUM</span>
                    <span class="block text-[12px] text-white/85">Satlantas Polres Bogor</span>
                </div>
            </div>

            <nav class="flex-1 min-h-0 overflow-y-auto overflow-x-hidden p-4 space-y-1.5 text-[14px]">
                <a href="{{ route('admin.dashboard') }}"
                   class="flex items-center min-h-[44px] px-3.5 rounded-[8px] font-bold {{ request()->routeIs('admin.dashboard') ? 'bg-white text-[#0B1F3A]' : 'text-white/90 hover:bg-white/10' }}">
                    Dashboard
                </a>
                <a href="{{ route('admin.pengajuan.index') }}"
                   class="flex items-center justify-between min-h-[44px] px-3.5 rounded-[8px] font-bold {{ request()->routeIs('admin.pengajuan.*') || request()->routeIs('admin.surat.create') || request()->routeIs('admin.surat.preview') ? 'bg-white text-[#0B1F3A]' : 'text-white/90 hover:bg-white/10' }}">
                    <span>Pengajuan</span>
                    @if(isset($countStnkBelum) && $countStnkBelum > 0)
                        <span class="px-2 py-0.5 rounded-[8px] text-[12px] font-bold bg-[#C9A227] text-[#0B1F3A]">
                            {{ $countStnkBelum }}
                        </span>
                    @endif
                </a>
                <a href="{{ route('admin.surat.index') }}"
                   class="flex items-center min-h-[44px] px-3.5 rounded-[8px] font-bold {{ request()->routeIs('admin.surat.index') ? 'bg-white text-[#0B1F3A]' : 'text-white/90 hover:bg-white/10' }}">
                    Surat Terbit
                </a>
                <a href="{{ route('admin.penandatangan.index') }}"
                   class="flex items-center min-h-[44px] px-3.5 rounded-[8px] font-bold {{ request()->routeIs('admin.penandatangan.*') ? 'bg-white text-[#0B1F3A]' : 'text-white/90 hover:bg-white/10' }}">
                    Penandatangan
                </a>
                <a href="{{ route('admin.users.index') }}"
                   class="flex items-center min-h-[44px] px-3.5 rounded-[8px] font-bold {{ request()->routeIs('admin.users.*') ? 'bg-white text-[#0B1F3A]' : 'text-white/90 hover:bg-white/10' }}">
                    Akun Pemohon
                </a>
                <a href="{{ route('admin.admins.index') }}"
                   class="flex items-center min-h-[44px] px-3.5 rounded-[8px] font-bold {{ request()->routeIs('admin.admins.*') ? 'bg-white text-[#0B1F3A]' : 'text-white/90 hover:bg-white/10' }}">
                    Akun Admin
                </a>
                <a href="{{ route('admin.audit-log.index') }}"
                   class="flex items-center min-h-[44px] px-3.5 rounded-[8px] font-bold {{ request()->routeIs('admin.audit-log.*') ? 'bg-white text-[#0B1F3A]' : 'text-white/90 hover:bg-white/10' }}">
                    Audit Log
                </a>
                <a href="{{ route('admin.security.index') }}"
                   class="flex items-center min-h-[44px] px-3.5 rounded-[8px] font-bold {{ request()->routeIs('admin.security.*') || request()->routeIs('2fa.*') ? 'bg-white text-[#0B1F3A]' : 'text-white/90 hover:bg-white/10' }}">
                    Keamanan Admin
                </a>
            </nav>

            <div class="p-4 border-t border-white/15 space-y-3">
                <div class="text-[12px] text-white/80">
                    <p class="font-bold text-white truncate">{{ auth()->user()->name }}</p>
                    <p class="truncate">{{ auth()->user()->email }}</p>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="w-full min-h-[44px] px-3.5 rounded-[8px] bg-[#B42318] hover:bg-[#911C13] text-white text-[14px] font-bold">
                        Keluar
                    </button>
                </form>
            </div>
        </aside>

        <div class="flex-1 flex flex-col min-w-0 min-h-screen lg:min-h-0 lg:h-screen lg:overflow-hidden">
            {{-- Mobile / Top Header --}}
            <header class="font-ui-arial lg:hidden bg-[#FFFFE0] text-[#0B1F3A] border-b border-[#D9D9B8] sticky top-0 z-40">
                <div class="px-4 h-16 flex items-center justify-between gap-3">
                    <div class="flex items-center gap-2.5">
                        <x-logo size="md" />
                        <span class="text-[14px] font-bold">Admin Unit Gakkum</span>
                    </div>
                    <button type="button"
                            @click="drawerOpen = !drawerOpen"
                            :aria-expanded="drawerOpen.toString()"
                            aria-controls="admin-mobile-drawer"
                            aria-label="Buka menu admin"
                            class="min-h-[40px] min-w-[40px] inline-flex items-center justify-center rounded-[8px] border border-[#0B1F3A]/30 bg-white text-[#0B1F3A] active:bg-[#0B1F3A] active:text-white">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                </div>

                <nav id="admin-mobile-drawer"
                     x-show="drawerOpen"
                     x-cloak
                     aria-label="Menu Mobile Admin"
                     class="border-t border-[#071529] px-4 py-3 space-y-1.5 bg-[#0B1F3A] text-white">
                    <a href="{{ route('admin.dashboard') }}" class="block min-h-[44px] px-3 py-2.5 rounded-[8px] text-[14px] font-bold text-white hover:bg-white/10">Dashboard</a>
                    <a href="{{ route('admin.pengajuan.index') }}" class="block min-h-[44px] px-3 py-2.5 rounded-[8px] text-[14px] font-bold text-white hover:bg-white/10">Pengajuan</a>
                    <a href="{{ route('admin.surat.index') }}" class="block min-h-[44px] px-3 py-2.5 rounded-[8px] text-[14px] font-bold text-white hover:bg-white/10">Surat Terbit</a>
                    <a href="{{ route('admin.penandatangan.index') }}" class="block min-h-[44px] px-3 py-2.5 rounded-[8px] text-[14px] font-bold text-white hover:bg-white/10">Penandatangan</a>
                    <a href="{{ route('admin.users.index') }}" class="block min-h-[44px] px-3 py-2.5 rounded-[8px] text-[14px] font-bold text-white hover:bg-white/10">Akun Pemohon</a>
                    <a href="{{ route('admin.admins.index') }}" class="block min-h-[44px] px-3 py-2.5 rounded-[8px] text-[14px] font-bold text-white hover:bg-white/10">Akun Admin</a>
                    <a href="{{ route('admin.audit-log.index') }}" class="block min-h-[44px] px-3 py-2.5 rounded-[8px] text-[14px] font-bold text-white hover:bg-white/10">Audit Log</a>
                    <a href="{{ route('admin.security.index') }}" class="block min-h-[44px] px-3 py-2.5 rounded-[8px] text-[14px] font-bold text-white hover:bg-white/10">Keamanan Admin</a>
                    <form method="POST" action="{{ route('logout') }}" class="pt-2 border-t border-white/15">
                        @csrf
                        <button type="submit" class="w-full text-left min-h-[44px] px-3 py-2.5 rounded-[8px] text-[14px] font-bold bg-[#B42318] text-white">Keluar</button>
                    </form>
                </nav>
            </header>

            <main id="main-content" class="flex-1 min-h-0 lg:overflow-y-auto lg:overscroll-contain">
                <div class="w-full max-w-[1200px] mx-auto px-4 sm:px-6 lg:px-8 py-8">
                    @yield('content')
                </div>
            </main>
        </div>
    </div>

    <x-toast />
</body>
</html>
