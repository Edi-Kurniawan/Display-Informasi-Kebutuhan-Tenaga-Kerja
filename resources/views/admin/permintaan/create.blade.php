<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Tambah Permintaan Tenaga Kerja
        </h2>
    </x-slot>

    <div class="p-6 max-w-xl">
        <form method="POST" action="{{ route('admin.permintaan.store') }}">
            @csrf

            <div class="mb-4">
                <label class="block mb-1">Nama Perusahaan</label>
                <input type="text" name="company_name" required
                       class="w-full border rounded px-3 py-2">
            </div>

            <div class="mb-4">
                <label class="block mb-1">Posisi</label>
                <input type="text" name="position" required
                       class="w-full border rounded px-3 py-2">
            </div>

            <div class="mb-4">
                <label class="block mb-1">Jumlah Tenaga</label>
                <input type="number" name="quantity" min="1" required
                       class="w-full border rounded px-3 py-2">
            </div>

            <div class="mb-4">
                <label class="block mb-1">Lokasi</label>
                <input type="text" name="location" required
                       class="w-full border rounded px-3 py-2">
            </div>

            <div class="mb-4">
                <label class="block mb-1">Deadline</label>
                <input type="date" name="deadline" required
                       class="w-full border rounded px-3 py-2">
            </div>

            <div class="flex gap-2">
                <button class="px-4 py-2 bg-blue-600 text-white rounded">
                    Simpan
                </button>
                <a href="{{ route('admin.permintaan.index') }}"
                   class="px-4 py-2 bg-gray-300 rounded">
                    Kembali
                </a>
            </div>
        </form>
    </div>
</x-app-layout>
