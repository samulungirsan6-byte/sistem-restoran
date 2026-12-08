<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Manajemen Meja Restoran
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if(session('success'))
                <div class="p-4 bg-green-100 border border-green-400 text-green-700 rounded">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="p-4 bg-red-100 border border-red-400 text-red-700 rounded">
                    <ul class="list-disc list-inside text-sm">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Form Tambah Meja -->
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <h3 class="font-semibold text-gray-700 mb-4">Tambah Meja Baru</h3>
                <form action="{{ route('tables.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-3 gap-3">
                    @csrf
                    <input type="text" name="table_number" placeholder="Nomor Meja (misal: Meja 06)" required
                           class="rounded-md border-gray-300 shadow-sm">
                    <input type="number" name="capacity" placeholder="Kapasitas Kursi (misal: 4)" min="1" max="20" required
                           class="rounded-md border-gray-300 shadow-sm">
                    <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">
                        Tambah Meja
                    </button>
                </form>
            </div>

            <!-- Daftar Meja -->
            <div class="bg-white p-6 shadow-sm sm:rounded-lg overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b bg-gray-50 text-sm text-gray-600">
                            <th class="py-3 px-4">Nomor Meja</th>
                            <th class="py-3 px-4">Kapasitas</th>
                            <th class="py-3 px-4">Status</th>
                            <th class="py-3 px-4">Simpan Perubahan</th>
                            <th class="py-3 px-4 text-right">Hapus</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse($tables as $table)
                            <tr>
                                <form action="{{ route('tables.update', $table) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <td class="py-3 px-4">
                                        <input type="text" name="table_number" value="{{ $table->table_number }}" required
                                               class="w-32 rounded-md border-gray-300 text-sm py-1 px-2">
                                    </td>
                                    <td class="py-3 px-4">
                                        <input type="number" name="capacity" value="{{ $table->capacity }}" min="1" max="20" required
                                               class="w-20 rounded-md border-gray-300 text-sm py-1 px-2">
                                    </td>
                                    <td class="py-3 px-4">
                                        <select name="status" class="rounded-md border-gray-300 text-sm py-1 px-2">
                                            <option value="available" {{ $table->status === 'available' ? 'selected' : '' }}>Available (Kosong)</option>
                                            <option value="occupied" {{ $table->status === 'occupied' ? 'selected' : '' }}>Occupied (Terisi)</option>
                                        </select>
                                    </td>
                                    <td class="py-3 px-4">
                                        <button type="submit" class="px-3 py-1 bg-amber-500 text-white text-xs rounded hover:bg-amber-600">
                                            Update
                                        </button>
                                    </td>
                                </form>
                                <td class="py-3 px-4 text-right">
                                    <form action="{{ route('tables.destroy', $table) }}" method="POST"
                                          onsubmit="return confirm('Hapus meja ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-3 py-1 bg-red-600 text-white text-xs rounded hover:bg-red-700">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-4 text-center text-gray-500">Belum ada data meja.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>