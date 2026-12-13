@extends('layouts.admin')
@section('title', 'Audit Log Sistem - Admin Unit Gakkum')

@section('content')
<div class="space-y-6">
    <x-breadcrumb :items="[
        ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
        ['label' => 'Audit Log'],
    ]" />

    <div class="space-y-1">
        <h1 class="text-[28px] font-bold text-[#0B1F3A]">Audit Log Sistem</h1>
        <p class="text-[14px] text-[#5B6470]">Catatan aktivitas autentikasi, transisi status, akses dokumen, dan penerbitan surat. Data pribadi sensitif tidak ditampilkan.</p>
    </div>

    <form method="GET" action="{{ route('admin.audit-log.index') }}" class="bg-white border border-[#E5E7EB] rounded-[8px] p-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 items-end">
        <x-select name="action" label="Aksi" :value="$action" placeholder="Semua Aksi" searchable>
            @foreach($actions as $act)
                <option value="{{ $act }}" {{ $action === $act ? 'selected' : '' }}>{{ $act }}</option>
            @endforeach
        </x-select>

        <x-select name="actor_id" label="Pelaku" :value="$actorId" placeholder="Semua Pelaku" searchable>
            @foreach($actors as $actor)
                <option value="{{ $actor->id }}" {{ (string) $actorId === (string) $actor->id ? 'selected' : '' }}>
                    {{ $actor->name }} ({{ $actor->role }})
                </option>
            @endforeach
        </x-select>

        <x-input name="from" label="Dari Tanggal" type="date" :value="$from" />
        <x-input name="to" label="Sampai Tanggal" type="date" :value="$to" />

        <div class="flex gap-2">
            <x-button type="submit" variant="primary" class="flex-1">Filter</x-button>
            <x-button :href="route('admin.audit-log.index')" variant="secondary">Reset</x-button>
        </div>
    </form>

    @if($logs->isEmpty())
        <div class="bg-white border border-[#E5E7EB] rounded-[8px]">
            <x-empty-state title="Belum Ada Entri Audit Log"
                           description="Tidak ada catatan aktivitas yang sesuai dengan filter." />
        </div>
    @else
        <x-data-table>
            <x-slot name="head">
                <th class="py-3 px-4">Waktu</th>
                <th class="py-3 px-4">Pelaku</th>
                <th class="py-3 px-4">Aksi</th>
                <th class="py-3 px-4">Target</th>
                <th class="py-3 px-4">IP</th>
                <th class="py-3 px-4">Ringkasan Meta</th>
            </x-slot>

            @foreach($logs as $log)
                <tr class="hover:bg-[#F5F7FA]">
                    <td class="py-3 px-4 font-mono text-[12px] text-[#5B6470] whitespace-nowrap">{{ $log->created_at?->format('Y-m-d H:i:s') }}</td>
                    <td class="py-3 px-4 font-bold text-[#1A1A1A]">{{ $log->actor->name ?? 'Sistem / Tamu' }}</td>
                    <td class="py-3 px-4 font-mono text-[12px] font-bold text-[#0B1F3A]">{{ $log->action }}</td>
                    <td class="py-3 px-4 text-[12px] text-[#5B6470]">{{ $log->target_type ? class_basename($log->target_type).' #'.$log->target_id : '-' }}</td>
                    <td class="py-3 px-4 font-mono text-[12px] text-[#5B6470]">{{ $log->ip ?: '-' }}</td>
                    <td class="py-3 px-4 font-mono text-[12px] text-[#5B6470] max-w-xs truncate">{{ $log->meta ? json_encode($log->meta) : '-' }}</td>
                </tr>
            @endforeach

            <x-slot name="mobile">
                @foreach($logs as $log)
                    <div class="p-4 space-y-1.5 text-[13px]">
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-mono font-bold text-[#0B1F3A]">{{ $log->action }}</span>
                            <span class="font-mono text-[12px] text-[#5B6470]">{{ $log->created_at?->format('d/m/Y H:i') }}</span>
                        </div>
                        <p class="font-bold text-[#1A1A1A]">{{ $log->actor->name ?? 'Sistem / Tamu' }} &middot; IP: {{ $log->ip ?: '-' }}</p>
                        <p class="font-mono text-[12px] text-[#5B6470] break-all">{{ $log->meta ? json_encode($log->meta) : '-' }}</p>
                    </div>
                @endforeach
            </x-slot>
        </x-data-table>

        <x-pagination :paginator="$logs" />
    @endif
</div>
@endsection
