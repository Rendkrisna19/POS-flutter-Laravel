<!-- resources/views/menus/edit.blade.php -->
<x-app-layout>
    <div class="max-w-2xl mx-auto mt-10">
        <div class="bg-white shadow-lg rounded-xl p-8">
            <h2 class="text-3xl font-bold text-blue-700 mb-8 text-center">Edit Menu</h2>
            <form action="{{ route('menus.update', $menu->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-1 gap-8 sm:grid-cols-2">
                    <div>
                        <label class="block text-blue-700 font-semibold mb-2" for="name">Nama Menu</label>
                        <input class="block w-full px-4 py-2 border border-blue-200 rounded-lg focus:ring-2 focus:ring-blue-400 focus:border-blue-400 transition" type="text" name="name" id="name" value="{{ $menu->name }}" required>
                    </div>
                    <div>
                        <label class="block text-blue-700 font-semibold mb-2" for="price">Harga</label>
                        <input class="block w-full px-4 py-2 border border-blue-200 rounded-lg focus:ring-2 focus:ring-blue-400 focus:border-blue-400 transition" type="number" name="price" id="price" value="{{ $menu->price }}" required>
                    </div>
                    <div>
                        <label class="block text-blue-700 font-semibold mb-2" for="category_id">Kategori</label>
                        <select name="category_id" id="category_id" class="block w-full px-4 py-2 border border-blue-200 rounded-lg focus:ring-2 focus:ring-blue-400 focus:border-blue-400 transition" required>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @if($menu->category_id == $category->id) selected @endif>{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-blue-700 font-semibold mb-2" for="image">Ganti Gambar (Opsional)</label>
                        <input class="block w-full text-sm text-blue-700 border border-blue-200 rounded-lg cursor-pointer bg-blue-50 focus:outline-none focus:ring-2 focus:ring-blue-400 transition" type="file" name="image" id="image">
                        @if ($menu->image_url)
                            <div class="mt-3">
                                <span class="text-xs text-blue-500">Gambar saat ini:</span>
                                <img src="{{ $menu->image_url }}" alt="{{ $menu->name }}" class="w-24 h-24 object-cover rounded-lg mt-2 border-2 border-blue-200 shadow">
                            </div>
                        @endif
                    </div>
                </div>
                <div class="flex justify-end mt-10">
                    <button type="submit" class="px-8 py-3 bg-blue-600 text-white font-semibold rounded-lg shadow hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-400 transition">
                        Update
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>