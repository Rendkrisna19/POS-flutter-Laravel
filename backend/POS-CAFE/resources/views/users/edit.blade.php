<x-app-layout>
    <h2 class="text-2xl font-semibold text-gray-700 mb-4">Edit Pengguna</h2>

    <div class="p-6 bg-white rounded-lg shadow-md">
        <form action="{{ route('users.update', $user->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-1 gap-6 mt-4 sm:grid-cols-2">
                <div>
                    <label class="text-gray-700" for="name">Nama Lengkap</label>
                    <input class="block w-full mt-1 border-gray-300 rounded-md shadow-sm" type="text" name="name" id="name" value="{{ old('name', $user->name) }}" required>
                    @error('name') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="text-gray-700" for="email">Alamat Email</label>
                    <input class="block w-full mt-1 border-gray-300 rounded-md shadow-sm" type="email" name="email" id="email" value="{{ old('email', $user->email) }}" required>
                    @error('email') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="text-gray-700" for="role">Role</label>
                    <select name="role" id="role" class="block w-full mt-1 border-gray-300 rounded-md shadow-sm" required>
                        <option value="kasir" {{ old('role', $user->role) == 'kasir' ? 'selected' : '' }}>Kasir</option>
                        <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Admin</option>
                    </select>
                    @error('role') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                </div>
                <div></div> <!-- Kolom kosong untuk layout -->
                <div>
                    <label class="text-gray-700" for="password">Password Baru (Opsional)</label>
                    <input class="block w-full mt-1 border-gray-300 rounded-md shadow-sm" type="password" name="password" id="password">
                    @error('password') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="text-gray-700" for="password_confirmation">Konfirmasi Password Baru</label>
                    <input class="block w-full mt-1 border-gray-300 rounded-md shadow-sm" type="password" name="password_confirmation" id="password_confirmation">
                </div>
            </div>

            <div class="flex justify-end mt-6">
                <button type="submit" class="px-6 py-2 leading-5 text-white transition-colors duration-200 transform bg-blue-600 rounded-md hover:bg-blue-700 focus:outline-none focus:bg-blue-700">Update</button>
            </div>
        </form>
    </div>
</x-app-layout>