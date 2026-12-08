<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Manajemen Daftar Menu
            </h2>
            <a href="{{ route('menus.create') }}" class="px-4 py-2 bg-indigo-600 text-white text-sm rounded-md hover:bg-indigo-700">
                + Tambah Menu
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if(session('success'))
                <div class="p-4 bg-green-100 border border-green-400 text-green-700 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white p-6 shadow-sm sm:rounded-lg overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b bg-gray-50 text-sm text-gray-600">
                            <th class="py-3 px-4">Foto</th>
                            <th class="py-3 px-4">Nama Menu</th>
                            <th class="py-3 px-4">Kategori</th>
                            <th class="py-3 px-4">Harga</th>
                            <th class="py-3 px-4">Stok</th>
                            <th class="py-3 px-4">Status</th>
                            <th class="py-3 px-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse($menus as $menu)
                            <tr>
                                <td class="py-3 px-4">
                                    @if($menu->image)
                                        <img src="{{ asset('storage/' . $menu->image) }}" alt="{{ $menu->name }}" class="w-14 h-14 object-cover rounded">
                                    @else
                                        <div class="w-14 h-14 bg-gray-200 rounded flex items-center justify-center text-xs text-gray-500">No IMG</div>
                                    @endif
                                </td>
                                <td class="py-3 px-4 font-medium">{{ $menu->name }}</td>
                                <td class="py-3 px-4 text-sm text-gray-600">{{ $menu->category->name }}</td>
                                <td class="py-3 px-4 text-sm">Rp {{ number_format($menu->price, 0, ',', '.') }}</td>
                                <td class="py-3 px-4 text-sm">{{ $menu->stock }}</td>
                                <td class="py-3 px-4 text-sm">
                                    @if($menu->is_available)
                                        <span class="px-2 py-1 bg-green-100 text-green-700 text-xs rounded-full">Tersedia</span>
                                    @else
                                        <span class="px-2 py-1 bg-red-100 text-red-700 text-xs rounded-full">Habis</span>
                                    @endif
                                </td>
                                <td class="py-3 px-4 text-right space-x-2">
                                    <a href="{{ route('menus.edit', $menu) }}" class="inline-block px-3 py-1 bg-amber-500 text-white text-xs rounded hover:bg-amber-600">
                                        Edit
                                    </a>
                                    <form action="{{ route('menus.destroy', $menu) }}" method="POST" class="inline-block"
                                          onsubmit="return confirm('Hapus menu ini?')">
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
                                <td colspan="7" class="py-4 text-center text-gray-500">Belum ada data menu.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>