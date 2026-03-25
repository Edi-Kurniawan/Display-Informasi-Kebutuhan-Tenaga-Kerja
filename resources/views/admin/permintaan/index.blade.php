@extends('layouts.admin')

@section('content')
<div class="space-y-6">

    {{-- HEADER --}}
    <div class="flex justify-between items-center bg-white p-6 rounded shadow">
        <div>
            <h1 class="text-2xl font-bold">Admin Panel</h1>
            <p class="text-sm text-gray-500">
                PT. Bina Utama Sakti - Manajemen Permintaan Tenaga Kerja
            </p>
        </div>

        <div class="flex gap-2">
            <a href="{{ route('admin.permintaan.create') }}"
               class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                + Tambah Permintaan
            </a>

            <a href="{{ url('/display') }}"
               target="_blank"
               class="bg-gray-700 text-white px-4 py-2 rounded hover:bg-gray-800">
                Lihat Display
            </a>
        </div>
    </div>

    {{-- STAT CARD --}}
    <div class="grid grid-cols-2 md:grid-cols-6 gap-4">
        @php
            $total = $permintaans->count();
            $baru = $permintaans->where('status','baru')->count();
            $proses = $permintaans->where('status','proses')->count();
            $terpenuhi = $permintaans->where('status','terpenuhi')->count();
            $tk = $permintaans->sum('quantity');
        @endphp

        <x-stat-card title="Total" :value="$total" />
        <x-stat-card title="Baru" :value="$baru" color="blue" />
        <x-stat-card title="Proses" :value="$proses" color="yellow" />
        <x-stat-card title="Terpenuhi" :value="$terpenuhi" color="green" />
        <x-stat-card title="Urgent" value="0" color="red" />
        <x-stat-card title="TK Needed" :value="$tk" color="purple" />
    </div>

    {{-- TABLE --}}
    <div class="bg-white rounded shadow overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-100 text-left">
                <tr>
                    <th class="p-3">Mitra</th>
                    <th class="p-3">Posisi</th>
                    <th class="p-3">Jumlah</th>
                    <th class="p-3">Lokasi</th>
                    <th class="p-3">Deadline</th>
                    <th class="p-3">Status</th>
                    <th class="p-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($permintaans as $p)
                <tr class="border-t hover:bg-gray-50">
                    <td class="p-3">
                        <div class="font-semibold">
                            {{ $p->company->name ?? '-' }}
                        </div>
                        <div class="text-xs text-gray-500">
                            ID: {{ $p->id }}
                        </div>
                    </td>

                    <td class="p-3">{{ $p->position }}</td>
                    <td class="p-3 font-semibold">{{ $p->quantity }} orang</td>
                    <td class="p-3">{{ $p->location }}</td>
                    <td class="p-3">
                        {{ \Carbon\Carbon::parse($p->deadline)->format('d/m/Y') }}
                    </td>

                    <td class="p-3">
                        @if($p->status === 'baru')
                            <span class="px-2 py-1 text-xs rounded bg-blue-100 text-blue-700">Baru</span>
                        @elseif($p->status === 'proses')
                            <span class="px-2 py-1 text-xs rounded bg-yellow-100 text-yellow-700">Proses</span>
                        @else
                            <span class="px-2 py-1 text-xs rounded bg-green-100 text-green-700">Terpenuhi</span>
                        @endif
                    </td>

                    <td class="px-4 py-3 flex gap-2">
                        <a href="{{ route('admin.permintaan.edit', $p->id) }}"
                            class="text-blue-600 hover:text-blue-800">
                            ✏️
                        </a>

                        <form action="{{ route('admin.permintaan.destroy', $p->id) }}"
                            method="POST"
                            onsubmit="return confirm('Yakin hapus permintaan ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="text-red-600 hover:text-red-800">🗑️</button>
                        </form>
                    </td>

                </tr>
                @empty
                <tr>
                    <td colspan="7" class="p-6 text-center text-gray-500">
                        Belum ada data permintaan
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
@endsection
