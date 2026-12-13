<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('code') - @yield('title')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full flex items-center justify-center bg-[#F5F7FA] text-[#1A1A1A] p-4">
    <main class="w-full max-w-lg bg-white border border-[#E5E7EB] rounded-[8px] shadow-sm p-8 text-center space-y-5">
        <div class="flex justify-center">
            <x-logo size="lg" />
        </div>
        <p class="text-[14px] font-bold uppercase tracking-wider text-[#B42318]">Kode Kesalahan @yield('code')</p>
        <h1 class="text-[28px] font-bold text-[#0B1F3A]">@yield('title')</h1>
        <p class="text-[15px] text-[#5B6470] max-w-[55ch] mx-auto">@yield('message')</p>
        <div class="flex flex-wrap justify-center gap-3 pt-2">
            <x-button :href="url('/')" variant="primary">Kembali ke Beranda</x-button>
            <x-button type="button" variant="secondary" onclick="window.history.back()">Halaman Sebelumnya</x-button>
        </div>
    </main>
</body>
</html>
