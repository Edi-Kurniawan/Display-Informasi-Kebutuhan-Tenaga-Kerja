<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Admin Panel - DISFO
        </h2>
    </x-slot>

    <div class="p-6">
        <h1 class="text-2xl font-bold mb-4">Dashboard Admin</h1>

        <a href="{{ route('admin.permintaan.index') }}"
           class="px-4 py-2 bg-blue-600 text-white rounded">
            Kelola Permintaan
        </a>

        <a href="/display"
           target="_blank"
           class="ml-2 px-4 py-2 bg-gray-800 text-white rounded">
            Lihat Display
        </a>
    </div>
</x-app-layout>
