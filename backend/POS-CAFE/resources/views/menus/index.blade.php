<!-- resources/views/menus/index.blade.php -->
<x-app-layout>
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-semibold text-gray-700">Manajemen Menu</h2>
        <a href="{{ route('menus.create') }}" class="px-4 py-2 text-sm font-medium leading-5 text-white transition-colors duration-150 bg-blue-600 border border-transparent rounded-lg active:bg-blue-600 hover:bg-blue-700 focus:outline-none focus:shadow-outline-blue">
            Tambah Menu
        </a>
    </div>

    @if (session('success'))
        <div class="p-4 mb-4 text-sm text-green-700 bg-green-100 rounded-lg" role="alert">
            <p>{{ session('success') }}</p>
        </div>
    @endif

    <div class="w-full overflow-hidden rounded-lg shadow-xs">
        <div class="w-full overflow-x-auto">
            <table class="w-full whitespace-no-wrap">
                <thead>
                    <tr class="text-xs font-semibold tracking-wide text-left text-gray-500 uppercase border-b bg-gray-50">
                        <th class="px-4 py-3">Gambar</th>
                        <th class="px-4 py-3">Nama Menu</th>
                        <th class="px-4 py-3">Kategori</th>
                        <th class="px-4 py-3">Harga</th>
                        <th class="px-4 py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y">
                    @forelse ($menus as $menu)
                    <tr class="text-gray-700">
                        <td class="px-4 py-3">
                            @if ($menu->image_url)
                                <img src="{{ $menu->image_url }}" alt="{{ $menu->name }}" class="w-16 h-16 object-cover rounded">
                            @else
                                <span class="text-xs text-gray-400">No Image</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-sm font-semibold">{{ $menu->name }}</td>
                        <td class="px-4 py-3 text-sm">{{ $menu->category->name }}</td>
                        <td class="px-4 py-3 text-sm">Rp {{ number_format($menu->price, 0, ',', '.') }}</td>
                        <td class="px-4 py-3 text-sm">
                            <form action="{{ route('menus.destroy',$menu->id) }}" method="POST">
                                <a href="{{ route('menus.edit',$menu->id) }}" class="px-2 py-1 text-sm font-medium text-blue-600 hover:text-blue-900">Edit</a>
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-2 py-1 text-sm font-medium text-red-600 hover:text-red-900" onclick="return confirm('Apakah Anda yakin ingin menghapus menu ini?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-4 py-3 text-center text-gray-500">
                            Belum ada menu yang ditambahkan.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-4 py-3 text-xs font-semibold tracking-wide text-gray-500 uppercase border-t bg-gray-50">
            {{ $menus->links() }}
        </div>
    </div>
</x-app-layout>