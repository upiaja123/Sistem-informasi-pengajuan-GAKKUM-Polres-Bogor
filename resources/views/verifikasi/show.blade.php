@extends('layouts.public')
@section('title', 'Verifikasi Keaslian Surat - Satlantas Polres Bogor')

@section('content')
<div class="max-w-lg mx-auto py-4" x-data="{ copied: false }">
    <div class="bg-white border border-[#E5E7EB] rounded-[8px] shadow-sm overflow-hidden">
        <div class="bg-[#0B1F3A] text-white p-6 flex items-center gap-4 border-b border-[#C9A227]/40">
            <x-logo size="lg" />
            <div>
                <p class="text-[12px] font-bold uppercase tracking-wider text-[#C9A227]">Unit Gakkum Satlantas Polres Bogor</p>
                <h1 class="text-[22px] font-bold leading-tight">Verifikasi Keaslian Surat</h1>
            </div>
        </div>

        <div class="p-6 space-y-6">
            <div class="p-5 rounded-[8px] border text-center {{ $isRevoked ? 'bg-[#FEF2F2] border-[#B42318] text-[#B42318]' : 'bg-[#ECFDF5] border-[#137333] text-[#137333]' }}">
                <span class="block text-[13px] font-bold uppercase tracking-wider">Status Dokumen Resmi</span>
                <span class="block text-[32px] font-bold tracking-wide mt-1">{{ $statusLabel }}</span>
                @if($isRevoked && $revokedAt)
                    <span class="block text-[14px] mt-1">Dicabut pada {{ $revokedAt->translatedFormat('d F Y H:i') }} WIB</span>
                @endif
            </div>

            <dl class="divide-y divide-[#E5E7EB] text-[15px]">
                <div class="py-3 flex flex-col sm:flex-row sm:justify-between gap-1">
                    <dt class="text-[#5B6470]">Nomor Surat</dt>
                    <dd class="font-bold text-[#0B1F3A]">{{ $nomorSurat }}</dd>
                </div>
                <div class="py-3 flex flex-col sm:flex-row sm:justify-between gap-1">
                    <dt class="text-[#5B6470]">Tanggal Terbit</dt>
                    <dd class="font-bold text-[#1A1A1A]">{{ $tanggalTerbit->translatedFormat('d F Y') }}</dd>
                </div>
                <div class="py-3 space-y-2">
                    <div class="flex items-center justify-between gap-2">
                        <dt class="text-[#5B6470]">Kode Integritas SHA-256 PDF</dt>
                        <button type="button"
                                @click="navigator.clipboard.writeText('{{ $pdfSha256 }}'); copied = true; setTimeout(() => copied = false, 2500)"
                                class="min-h-[36px] px-3 rounded-[8px] border border-[#0B1F3A] text-[13px] font-bold text-[#0B1F3A] hover:bg-[#F5F7FA]">
                            <span x-text="copied ? 'Tersalin' : 'Salin SHA-256'"></span>
                        </button>
                    </div>
                    <dd class="p-3 rounded-[8px] bg-[#F5F7FA] border border-[#E5E7EB] font-mono text-[13px] text-[#1A1A1A] break-all">
                        {{ $pdfSha256 }}
                    </dd>
                </div>
            </dl>
        </div>
    </div>
</div>
@endsection
