<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Detail Laporan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="mb-4">
                        <p class="text-gray-700"><strong class="text-gray-900">Nama Pelapor:</strong> {{ $pengaduan->nama_pelapor }}</p>
                    </div>
                    <div class="mb-4">
                        <p class="text-gray-700"><strong class="text-gray-900">Kelas / Jabatan:</strong> {{ $pengaduan->kelas }}</p>
                    </div>
                    <div class="mb-4">
                        <p class="text-gray-700"><strong class="text-gray-900">Jenis Sarana:</strong> {{ $pengaduan->jenis_sarana }}</p>
                    </div>
                    <div class="mb-4">
                        <p class="text-gray-700"><strong class="text-gray-900">Lokasi:</strong> {{ $pengaduan->lokasi }}</p>
                    </div>
                    <div class="mb-4">
                        <p class="text-gray-700"><strong class="text-gray-900">Deskripsi Masalah:</strong> {{ $pengaduan->deskripsi_masalah }}</p>
                    </div>
                    <div class="mb-4">
                        <p class="text-gray-700"><strong class="text-gray-900">Status:</strong> 
                            <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded">{{ $pengaduan->status }}</span>
                        </p>
                    </div>
                    <div class="flex items-center justify-between mt-6">
                        <a href="{{ route('pengaduans.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                            Kembali
                        </a>
                        <a href="{{ route('pengaduans.edit', $pengaduan->id) }}" class="bg-yellow-500 hover:bg-yellow-700 text-white font-bold py-2 px-4 rounded">
                            Edit Laporan
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>