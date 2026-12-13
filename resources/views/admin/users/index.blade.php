@extends('layouts.admin')
@section('title', 'Kelola Akun Pemohon - Admin Unit Gakkum')

@section('content')
<div class="space-y-6">
    <x-breadcrumb :items="[
        ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
        ['label' => 'Akun Pemohon'],
    ]" />

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="space-y-1">
            <h1 class="text-[28px] font-bold text-[#0B1F3A]">Kelola Akun Pemohon</h1>
            <p class="text-[14px] text-[#5B6470]">Buat akun pemohon, aktifkan/nonaktifkan akun, dan buka kunci akun yang terkunci.</p>
        </div>
        <x-button :href="route('admin.users.create')" variant="primary">Buat Akun Pemohon</x-button>
    </div>

    <form method="GET" action="{{ route('admin.users.index') }}" class="bg-white border border-[#E5E7EB] rounded-[8px] p-4 flex flex-col sm:flex-row gap-3 items-end">
        <div class="flex-1 w-full">
            <x-input name="q" label="Cari Nama atau Email" :value="$search" placeholder="Nama atau alamat email..." />
        </div>
        <div class="flex gap-2 w-full sm:w-auto">
            <x-button type="submit" variant="primary" class="flex-1 sm:flex-none">Cari</x-button>
            <x-button :href="route('admin.users.index')" variant="secondary">Reset</x-button>
        </div>
    </form>

    @if($users->isEmpty())
        <div class="bg-white border border-[#E5E7EB] rounded-[8px]">
            <x-empty-state title="Akun Tidak Ditemukan"
                           description="Tidak ada akun yang cocok dengan kata kunci pencarian Anda."
                           actionLabel="Reset Pencarian"
                           :actionUrl="route('admin.users.index')" />
        </div>
    @else
        <x-data-table>
            <x-slot name="head">
                <th class="py-3 px-4">Nama</th>
                <th class="py-3 px-4">Email</th>
                <th class="py-3 px-4">Peran</th>
                <th class="py-3 px-4">Status Akun</th>
                <th class="py-3 px-4">2FA</th>
                <th class="py-3 px-4 text-right">Tindakan</th>
            </x-slot>

            @foreach($users as $u)
                <tr class="hover:bg-[#F5F7FA]">
                    <td class="py-3.5 px-4 font-bold text-[#1A1A1A]">{{ $u->name }}</td>
                    <td class="py-3.5 px-4 text-[#5B6470]">{{ $u->email }}</td>
                    <td class="py-3.5 px-4 uppercase text-[12px] font-bold text-[#0B1F3A]">{{ $u->role }}</td>
                    <td class="py-3.5 px-4 space-x-1">
                        @if($u->is_active)
                            <x-status-badge status="aktif" />
                        @else
                            <span class="inline-flex items-center px-2.5 py-1 rounded-[8px] border border-[#FECACA] bg-[#FEF2F2] text-[13px] font-bold text-[#B42318]">Nonaktif</span>
                        @endif
                        @if($u->isLocked())
                            <span class="inline-flex items-center px-2.5 py-1 rounded-[8px] border border-[#FDE68A] bg-[#FEF3C7] text-[13px] font-bold text-[#B54708]">Terkunci</span>
                        @endif
                    </td>
                    <td class="py-3.5 px-4 text-[13px] text-[#5B6470]">{{ $u->hasTwoFactorEnabled() ? 'Aktif' : 'Belum' }}</td>
                    <td class="py-3.5 px-4">
                        <div class="flex items-center justify-end gap-1.5">
                            <x-button :href="route('admin.users.show', $u)" variant="secondary" size="icon" title="Detail Akun" aria-label="Detail Akun">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                            </x-button>
                            @can('update', $u)
                                <x-button :href="route('admin.users.edit', $u)" variant="secondary" size="icon" title="Ubah Akun" aria-label="Ubah Akun">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                    </svg>
                                </x-button>
                            @endcan
                            @if($u->isLocked() && auth()->user()->can('unlock', $u))
                                <x-confirm-modal :id="'unlock-' . $u->id"
                                                 title="Buka Kunci Akun"
                                                 message="Yakin ingin membuka kunci akun {{ $u->name }}?"
                                                 :action="route('admin.users.unlock', $u)"
                                                 confirmLabel="Buka Kunci">
                                    <x-slot name="trigger">
                                        <x-button type="button" variant="secondary" size="icon" title="Buka Kunci Akun" aria-label="Buka Kunci Akun">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 11V7a4 4 0 118 0m-4 8v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2z"/>
                                            </svg>
                                        </x-button>
                                    </x-slot>
                                </x-confirm-modal>
                            @endif

                            @if($u->is_active && auth()->user()->can('deactivate', $u))
                                <x-confirm-modal :id="'deact-' . $u->id"
                                                 title="Nonaktifkan Akun"
                                                 message="Akun {{ $u->name }} tidak akan dapat masuk ke sistem setelah dinonaktifkan."
                                                 :action="route('admin.users.deactivate', $u)"
                                                 confirmLabel="Nonaktifkan"
                                                 confirmVariant="danger">
                                    <x-slot name="trigger">
                                        <x-button type="button" variant="danger" size="icon" title="Nonaktifkan Akun" aria-label="Nonaktifkan Akun">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/>
                                            </svg>
                                        </x-button>
                                    </x-slot>
                                </x-confirm-modal>
                            @elseif(!$u->is_active && auth()->user()->can('activate', $u))
                                <x-confirm-modal :id="'act-' . $u->id"
                                                 title="Aktifkan Kembali Akun"
                                                 message="Akun {{ $u->name }} akan dapat mengakses sistem kembali."
                                                 :action="route('admin.users.activate', $u)"
                                                 confirmLabel="Aktifkan">
                                    <x-slot name="trigger">
                                        <x-button type="button" variant="primary" size="icon" title="Aktifkan Akun" aria-label="Aktifkan Akun">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                            </svg>
                                        </x-button>
                                    </x-slot>
                                </x-confirm-modal>
                            @endif

                            @can('delete', $u)
                                <x-confirm-modal :id="'del-' . $u->id"
                                                 title="Hapus Akun Pemohon"
                                                 message="Akun {{ $u->name }} akan dihapus permanen. Lanjutkan?"
                                                 :action="route('admin.users.destroy', $u)"
                                                 method="DELETE"
                                                 confirmLabel="Hapus"
                                                 confirmVariant="danger">
                                    <x-slot name="trigger">
                                        <x-button type="button" variant="danger" size="icon" title="Hapus Akun" aria-label="Hapus Akun">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                        </x-button>
                                    </x-slot>
                                </x-confirm-modal>
                            @endcan
                        </div>
                    </td>
                </tr>
            @endforeach

            <x-slot name="mobile">
                @foreach($users as $u)
                    <div class="p-4 space-y-2.5">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-[14px] font-bold text-[#0B1F3A]">{{ $u->name }}</span>
                            <span class="text-[12px] font-bold uppercase text-[#5B6470]">{{ $u->role }}</span>
                        </div>
                        <p class="text-[13px] text-[#5B6470]">{{ $u->email }}</p>
                        <div class="flex flex-wrap gap-2">
                            <x-button :href="route('admin.users.show', $u)" variant="secondary">Detail</x-button>
                            @can('update', $u)
                                <x-button :href="route('admin.users.edit', $u)" variant="secondary">Ubah</x-button>
                            @endcan
                            @if($u->isLocked() && auth()->user()->can('unlock', $u))
                                <form method="POST" action="{{ route('admin.users.unlock', $u) }}">@csrf<x-button type="submit" variant="secondary">Buka Kunci</x-button></form>
                            @endif
                            @if($u->is_active && auth()->user()->can('deactivate', $u))
                                <form method="POST" action="{{ route('admin.users.deactivate', $u) }}">@csrf<x-button type="submit" variant="danger">Nonaktifkan</x-button></form>
                            @elseif(!$u->is_active && auth()->user()->can('activate', $u))
                                <form method="POST" action="{{ route('admin.users.activate', $u) }}">@csrf<x-button type="submit" variant="primary">Aktifkan</x-button></form>
                            @endif
                            @can('delete', $u)
                                <form method="POST" action="{{ route('admin.users.destroy', $u) }}">@csrf @method('DELETE')<x-button type="submit" variant="danger">Hapus</x-button></form>
                            @endcan
                        </div>
                    </div>
                @endforeach
            </x-slot>
        </x-data-table>

        <x-pagination :paginator="$users" />
    @endif
</div>
@endsection
