<!-- resources/views/categories/index.blade.php -->
<x-app-layout>
    <div x-data="{ 
        showCreateModal: false, 
        showEditModal: false, 
        categoryToEdit: {}
    }">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-semibold text-gray-700">Manajemen Kategori</h2>
            <button @click="showCreateModal = true" class="px-4 py-2 text-sm font-medium leading-5 text-white transition-colors duration-150 bg-blue-600 border border-transparent rounded-lg active:bg-blue-600 hover:bg-blue-700 focus:outline-none focus:shadow-outline-blue">
                Tambah Kategori
            </button>
        </div>

        <!-- Pesan Sukses -->
        @if (session('success'))
            <div class="p-4 mb-4 text-sm text-green-700 bg-green-100 rounded-lg" role="alert">
                <p>{{ session('success') }}</p>
            </div>
        @endif
        
        <!-- Pesan Error Validasi -->
        @if ($errors->any())
            <div class="p-4 mb-4 text-sm text-red-700 bg-red-100 rounded-lg" role="alert">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Tabel Kategori -->
        <div class="w-full overflow-hidden rounded-lg shadow-xs">
            <div class="w-full overflow-x-auto">
                <table class="w-full whitespace-no-wrap">
                    <thead>
                        <tr class="text-xs font-semibold tracking-wide text-left text-gray-500 uppercase border-b bg-gray-50">
                            <th class="px-4 py-3">Nama Kategori</th>
                            <th class="px-4 py-3">Jumlah Menu</th>
                            <th class="px-4 py-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y">
                        @forelse ($categories as $category)
                        <tr class="text-gray-700">
                            <td class="px-4 py-3 text-sm font-semibold">{{ $category->name }}</td>
                            <td class="px-4 py-3 text-sm">{{ $category->menus_count ?? 0 }}</td>
                            <td class="px-4 py-3 text-sm">
                                <button @click="showEditModal = true; categoryToEdit = {{ $category }}" class="px-2 py-1 text-sm font-medium text-blue-600 hover:text-blue-900">Edit</button>
                                <form action="{{ route('categories.destroy', $category->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-2 py-1 text-sm font-medium text-red-600 hover:text-red-900" onclick="return confirm('Menghapus kategori akan menghapus semua menu di dalamnya. Anda yakin?')">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="px-4 py-3 text-center text-gray-500">
                                Belum ada kategori yang ditambahkan.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="px-4 py-3 text-xs font-semibold tracking-wide text-gray-500 uppercase border-t bg-gray-50">
                {{ $categories->links() }}
            </div>
        </div>

        <!-- Modal Create -->
        <div x-show="showCreateModal" x-cloak class="fixed inset-0 z-30 flex items-center justify-center overflow-auto bg-black bg-opacity-50" @keydown.escape.window="showCreateModal = false">
            <div @click.away="showCreateModal = false" class="w-full max-w-md p-6 mx-auto bg-white rounded-md shadow-lg">
                <div class="flex items-center justify-between">
                    <h3 class="text-2xl font-semibold">Tambah Kategori Baru</h3>
                    <button @click="showCreateModal = false" class="text-gray-500 hover:text-gray-800">&times;</button>
                </div>
                <form action="{{ route('categories.store') }}" method="POST" class="mt-4">
                    @csrf
                    <div class="mb-4">
                        <label class="block mb-2 text-sm font-medium text-gray-700" for="name">Nama Kategori</label>
                        <input type="text" name="name" id="name" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:border-blue-500 focus:ring-blue-500" required>
                    </div>
                    <div class="flex justify-end mt-6">
                        <button type="button" @click="showCreateModal = false" class="px-4 py-2 mr-2 text-gray-800 bg-gray-200 rounded-md hover:bg-gray-300">Batal</button>
                        <button type="submit" class="px-4 py-2 text-white bg-blue-600 rounded-md hover:bg-blue-700">Simpan</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Modal Edit -->
        <div x-show="showEditModal" x-cloak class="fixed inset-0 z-30 flex items-center justify-center overflow-auto bg-black bg-opacity-50" @keydown.escape.window="showEditModal = false">
            <div @click.away="showEditModal = false" class="w-full max-w-md p-6 mx-auto bg-white rounded-md shadow-lg">
                <div class="flex items-center justify-between">
                    <h3 class="text-2xl font-semibold">Edit Kategori</h3>
                    <button @click="showEditModal = false" class="text-gray-500 hover:text-gray-800">&times;</button>
                </div>
                <form :action="`/categories/${categoryToEdit.id}`" method="POST" class="mt-4">
                    @csrf
                    @method('PUT')
                    <div class="mb-4">
                        <label class="block mb-2 text-sm font-medium text-gray-700" for="edit_name">Nama Kategori</label>
                        <input type="text" name="name" id="edit_name" x-model="categoryToEdit.name" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:border-blue-500 focus:ring-blue-500" required>
                    </div>
                    <div class="flex justify-end mt-6">
                        <button type="button" @click="showEditModal = false" class="px-4 py-2 mr-2 text-gray-800 bg-gray-200 rounded-md hover:bg-gray-300">Batal</button>
                        <button type="submit" class="px-4 py-2 text-white bg-blue-600 rounded-md hover:bg-blue-700">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>