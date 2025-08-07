<!-- resources/views/menus/create.blade.php -->
<x-app-layout>
    <div class="max-w-2xl mx-auto py-10">
        <div class="bg-white rounded-2xl shadow-lg p-8">
            <h2 class="text-3xl font-bold text-gray-800 mb-8 text-center">Tambah Menu Baru</h2>
            <form action="{{ route('menus.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-gray-700 font-medium mb-2" for="name">Nama Menu</label>
                        <input
                            class="block w-full px-4 py-2 border border-gray-300 rounded-lg focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 transition"
                            type="text" name="name" id="name" required>
                    </div>
                    <div>
                        <label class="block text-gray-700 font-medium mb-2" for="price">Harga</label>
                        <input
                            class="block w-full px-4 py-2 border border-gray-300 rounded-lg focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 transition"
                            type="number" name="price" id="price" required>
                    </div>
                    <div>
                        <label class="block text-gray-700 font-medium mb-2" for="category_id">Kategori</label>
                        <select
                            name="category_id" id="category_id"
                            class="block w-full px-4 py-2 border border-gray-300 rounded-lg focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 transition"
                            required>
                            <option value="">Pilih Kategori</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-gray-700 font-medium mb-2" for="image">Gambar Menu</label>
                        <input
                            class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 transition"
                            type="file" name="image" id="image">
                    </div>
                </div>
                <div class="flex justify-end">
                    <button type="submit"
                        class="inline-flex items-center px-8 py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-lg shadow-md transition">
                        <svg class="w-5 h-5 mr-2 -ml-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                        </svg>
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>