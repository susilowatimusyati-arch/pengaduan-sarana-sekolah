<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Admin Dashboard - Kelola Pengaduan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Statistik Cards -->
            <div class="grid grid-cols-1 md:grid-cols-5 gap-4 mb-6">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-gray-900">
                        <h3 class="text-lg font-semibold">Total Laporan</h3>
                        <p class="text-3xl font-bold text-blue-600">{{ $totalLaporan }}</p>
                    </div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-gray-900">
                        <h3 class="text-lg font-semibold">Pending</h3>
                        <p class="text-3xl font-bold text-yellow-600">{{ $totalPending }}</p>
                    </div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-gray-900">
                        <h3 class="text-lg font-semibold">Proses</h3>
                        <p class="text-3xl font-bold text-blue-600">{{ $totalProses }}</p>
                    </div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-gray-900">
                        <h3 class="text-lg font-semibold">Selesai</h3>
                        <p class="text-3xl font-bold text-green-600">{{ $totalSelesai }}</p>
                    </div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-gray-900">
                        <h3 class="text-lg font-semibold">Total User</h3>
                        <p class="text-3xl font-bold text-purple-600">{{ $totalUser }}</p>
                    </div>
                </div>
            </div>

            <!-- Tabel Laporan -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="mb-4 flex justify-between items-center">
                        <h3 class="text-lg font-semibold">Semua Laporan Pengaduan</h3>
                        <a href="{{ route('pengaduans.create') }}" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                            + Tambah Aspirasi Baru
                        </a>
                    </div>
                    
                    @if ($message = Session::get('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                            {{ $message }}
                        </div>
                    @endif

                    <table class="table-auto w-full border-collapse border border-gray-300">
                        <thead>
                            <tr class="bg-gray-100">
                                <th class="border border-gray-300 px-4 py-2">No</th>
                                <th class="border border-gray-300 px-4 py-2">Pelapor</th>
                                <th class="border border-gray-300 px-4 py-2">Kelas</th>
                                <th class="border border-gray-300 px-4 py-2">Sarana</th>
                                <th class="border border-gray-300 px-4 py-2">Lokasi</th>
                                <th class="border border-gray-300 px-4 py-2">Status</th>
                                <th class="border border-gray-300 px-4 py-2">Aksi Admin</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($pengaduans as $p)
                            <tr>
                                <td class="border border-gray-300 px-4 py-2">{{ $loop->iteration }}</td>
                                <td class="border border-gray-300 px-4 py-2">{{ $p->nama_pelapor }}</td>
                                <td class="border border-gray-300 px-4 py-2">{{ $p->kelas }}</td>
                                <td class="border border-gray-300 px-4 py-2">{{ $p->jenis_sarana }}</td>
                                <td class="border border-gray-300 px-4 py-2">{{ $p->lokasi }}</td>
                                <td class="border border-gray-300 px-4 py-2">
                                    <span class="bg-{{ $p->status === 'Pending' ? 'yellow' : ($p->status === 'Proses' ? 'blue' : 'green') }}-100 text-{{ $p->status === 'Pending' ? 'yellow' : ($p->status === 'Proses' ? 'blue' : 'green') }}-800 px-2 py-1 rounded text-sm">
                                        {{ $p->status }}
                                    </span>
                                </td>
                                <td class="border border-gray-300 px-4 py-2">
                                    <!-- Update Status -->
                                    <form action="{{ route('admin.update-status', $p->id) }}" method="POST" class="inline">
                                        @csrf
                                        <select name="status" class="border border-gray-300 px-2 py-1 rounded text-sm">
                                            <option value="Pending" {{ $p->status === 'Pending' ? 'selected' : '' }}>Pending</option>
                                            <option value="Proses" {{ $p->status === 'Proses' ? 'selected' : '' }}>Proses</option>
                                            <option value="Selesai" {{ $p->status === 'Selesai' ? 'selected' : '' }}>Selesai</option>
                                        </select>
                                        <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-1 px-3 rounded text-sm ml-1">
                                            Update
                                        </button>
                                    </form>
                                    
                                    <!-- View Detail -->
                                    <a href="{{ route('pengaduans.show', $p->id) }}" class="inline-block ml-2 text-blue-600 hover:text-blue-800 text-sm">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>

                    <div class="mt-4">
                        {{ $pengaduans->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>