@extends('layouts.admin')
@section('title', 'Kelola Akun Admin - Admin Unit Gakkum')

@section('content')
<div class="space-y-6">
    <x-breadcrumb :items="[
        ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
        ['label' => 'Akun Admin'],
    ]" />

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-[28px] font-bold text-[#0B1F3A]">Kelola Akun Admin</h1>
            <p class="text-[14px] text-[#5B6470]">Kelola akun petugas admin Unit Gakkum. Admin tidak dapat menonaktifkan atau menghapus akunnya sendiri maupun admin aktif terakhir.</p>
        </div>
        <x-button :href="route('admin.admins.create')" variant="primary" size="sm">Buat Akun Admin</x-button>
    </div>

    <form method="GET" action="{{ route('admin.admins.index') }}"
          class="bg-white border border-[#E5E7EB] rounded-[8px] p-4 flex flex-col sm:flex-row gap-3 items-end">
        <div class="flex-1 w-full">
            <x-input name="q" label="Cari Nama atau Email Admin" :value="$search" placeholder="Nama atau alamat email..." />
        </div>
        <div class="flex gap-2 w-full sm:w-auto">
            <x-button type="submit" variant="primary" size="sm" class="flex-1 sm:flex-none">Cari</x-button>
            <x-button :href="route('admin.admins.index')" variant="secondary" size="sm">Reset</x-button>
        </div>
    </form>

    @if ($errors->any())
        <x-banner variant="danger">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </x-banner>
    @endif

    @if($admins->isEmpty())
        <div class="bg-white border border-[#E5E7EB] rounded-[8px]">
            <x-empty-state title="Tidak Ada Akun Admin"
                           description="Tidak ada akun admin yang sesuai dengan filter pencarian Anda." />
        </div>
    @else
        <x-data-table>
            <x-slot name="head">
                <th class="py-3 px-4">Nama</th>
                <th class="py-3 px-4">Email</th>
                <th class="py-3 px-4">No. HP</th>
                <th class="py-3 px-4">Status Akun</th>
                <th class="py-3 px-4">2FA</th>
                <th class="py-3 px-4 text-right">Tindakan</th>
            </x-slot>

            @foreach($admins as $a)
                <tr class="hover:bg-[#F5F7FA]">
                    <td class="py-3.5 px-4 font-bold text-[#0B1F3A]">
                        {{ $a->name }}
                        @if($a->id === auth()->id())
                            <span class="ml-1.5 px-2 py-0.5 rounded-[6px] bg-[#E0F2FE] text-[#0369A1] text-[11px] font-bold">Anda</span>
                        @endif
                    </td>
                    <td class="py-3.5 px-4 text-[#5B6470]">{{ $a->email }}</td>
                    <td class="py-3.5 px-4 font-mono text-[13px] text-[#5B6470]">{{ $a->no_hp ?? '-' }}</td>
                    <td class="py-3.5 px-4 space-x-1">
                        @if($a->is_active)
                            <span class="inline-flex items-center px-2.5 py-1 rounded-[8px] border border-[#BBF7D0] bg-[#ECFDF3] text-[13px] font-bold text-[#137333]">Aktif</span>
                        @else
                            <span class="inline-flex items-center px-2.5 py-1 rounded-[8px] border border-[#FECACA] bg-[#FEF2F2] text-[13px] font-bold text-[#B42318]">Nonaktif</span>
                        @endif
                        @if($a->isLocked())
                            <span class="inline-flex items-center px-2.5 py-1 rounded-[8px] border border-[#FDE68A] bg-[#FEF3C7] text-[13px] font-bold text-[#B54708]">Terkunci</span>
                        @endif
                    </td>
                    <td class="py-3.5 px-4 text-[13px] text-[#5B6470]">{{ $a->hasTwoFactorEnabled() ? 'Aktif' : 'Belum' }}</td>
                    <td class="py-3.5 px-4">
                        <div class="flex items-center justify-end gap-1.5">
                            <x-button :href="route('admin.admins.show', $a)" variant="secondary" size="icon" title="Detail Admin" aria-label="Detail Admin">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                            </x-button>

                            <x-button :href="route('admin.admins.edit', $a)" variant="secondary" size="icon" title="Ubah Admin" aria-label="Ubah Admin">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                </svg>
                            </x-button>

                            @if($a->isLocked())
                                <x-confirm-modal :id="'unlock-admin-' . $a->id"
                                                 title="Buka Kunci Akun Admin"
                                                 message="Yakin ingin membuka kunci akun {{ $a->name }}?"
                                                 :action="route('admin.admins.unlock', $a)"
                                                 confirmLabel="Buka Kunci">
                                    <x-slot name="trigger">
                                        <x-button type="button" variant="secondary" size="icon" title="Buka Kunci" aria-label="Buka Kunci">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 11V7a4 4 0 118 0m-4 8v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2z"/>
                                            </svg>
                                        </x-button>
                                    </x-slot>
                                </x-confirm-modal>
                            @endif

                            @if($a->id !== auth()->id())
                                @if($a->is_active && auth()->user()->can('deactivate', $a))
                                    <x-confirm-modal :id="'deact-admin-' . $a->id"
                                                     title="Nonaktifkan Akun Admin"
                                                     message="Akun {{ $a->name }} tidak akan dapat masuk ke sistem setelah dinonaktifkan."
                                                     :action="route('admin.admins.deactivate', $a)"
                                                     confirmLabel="Nonaktifkan"
                                                     confirmVariant="danger">
                                        <x-slot name="trigger">
                                            <x-button type="button" variant="danger" size="icon" title="Nonaktifkan Admin" aria-label="Nonaktifkan Admin">
                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/>
                                                </svg>
                                            </x-button>
                                        </x-slot>
                                    </x-confirm-modal>
                                @elseif(!$a->is_active)
                                    <x-confirm-modal :id="'act-admin-' . $a->id"
                                                     title="Aktifkan Kembali Akun Admin"
                                                     message="Akun {{ $a->name }} akan dapat mengakses sistem kembali."
                                                     :action="route('admin.admins.activate', $a)"
                                                     confirmLabel="Aktifkan">
                                        <x-slot name="trigger">
                                            <x-button type="button" variant="primary" size="icon" title="Aktifkan Admin" aria-label="Aktifkan Admin">
                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                                </svg>
                                            </x-button>
                                        </x-slot>
                                    </x-confirm-modal>
                                @endif

                                <x-confirm-modal :id="'del-admin-' . $a->id"
                                                 title="Hapus Akun Admin"
                                                 message="Akun admin {{ $a->name }} akan dihapus permanen. Lanjutkan?"
                                                 :action="route('admin.admins.destroy', $a)"
                                                 method="DELETE"
                                                 confirmLabel="Hapus"
                                                 confirmVariant="danger">
                                    <x-slot name="trigger">
                                        <x-button type="button" variant="danger" size="icon" title="Hapus Admin" aria-label="Hapus Admin">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                        </x-button>
                                    </x-slot>
                                </x-confirm-modal>
                            @endif
                        </div>
                    </td>
                </tr>
            @endforeach

            <x-slot name="mobile">
                @foreach($admins as $a)
                    <div class="p-4 space-y-2.5">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-[14px] font-bold text-[#0B1F3A]">{{ $a->name }}</span>
                            <span class="text-[12px] font-bold {{ $a->is_active ? 'text-[#137333]' : 'text-[#B42318]' }}">
                                {{ $a->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </div>
                        <p class="text-[13px] text-[#5B6470]">{{ $a->email }}</p>
                        <div class="flex items-center gap-2">
                            <x-button :href="route('admin.admins.show', $a)" variant="secondary" size="icon" title="Detail" aria-label="Detail">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                            </x-button>
                            <x-button :href="route('admin.admins.edit', $a)" variant="secondary" size="icon" title="Ubah" aria-label="Ubah">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                </svg>
                            </x-button>
                        </div>
                    </div>
                @endforeach
            </x-slot>
        </x-data-table>

        <x-pagination :paginator="$admins" />
    @endif
</div>
@endsection
