@extends('layouts.admin')

@section('title', 'Edit User - ' . $user->name)

@section('content')
  <div class="p-8">
    <div class="mx-auto max-w-4xl">
      <!-- Header -->
      <div class="mb-8">
        <a href="{{ route('admin.users.index') }}" class="text-sm font-semibold text-blue-600 hover:text-blue-800">
          ← Kembali ke Daftar User
        </a>
        <h1 class="mt-4 text-3xl font-bold text-gray-900">Edit User: {{ $user->name }}</h1>
        <p class="mt-2 text-sm text-gray-600">Ubah data dan informasi pengguna</p>
      </div>

      <!-- Form Card -->
      <div class="grid grid-cols-3 gap-8">
        <!-- Main Form -->
        <div class="col-span-2">
          <div class="overflow-hidden rounded-lg bg-white shadow-md">
            <form action="{{ route('admin.users.update', $user) }}" method="POST" class="p-8">
              @csrf
              @method('PUT')

              <!-- Name -->
              <div class="mb-6">
                <label for="name" class="mb-2 block text-sm font-semibold text-gray-900">
                  Nama <span class="text-red-500">*</span>
                </label>
                <input type="text" id="name" name="name" required value="{{ $user->name }}"
                  class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                @error('name')
                  <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
              </div>

              <!-- Email -->
              <div class="mb-6">
                <label for="email" class="mb-2 block text-sm font-semibold text-gray-900">
                  Email <span class="text-red-500">*</span>
                </label>
                <input type="email" id="email" name="email" required value="{{ $user->email }}"
                  class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                @error('email')
                  <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
              </div>

              <!-- Phone -->
              <div class="mb-6">
                <label for="phone" class="mb-2 block text-sm font-semibold text-gray-900">
                  Nomor Telepon
                </label>
                <input type="tel" id="phone" name="phone" value="{{ $user->phone ?? '' }}"
                  class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                @error('phone')
                  <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
              </div>

              <!-- Address -->
              <div class="mb-6">
                <label for="address" class="mb-2 block text-sm font-semibold text-gray-900">
                  Alamat
                </label>
                <textarea id="address" name="address" rows="2"
                  class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">{{ $user->address ?? '' }}</textarea>
                @error('address')
                  <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
              </div>

              <!-- Birth Date -->
              <div class="mb-6">
                <label for="birth_date" class="mb-2 block text-sm font-semibold text-gray-900">
                  Tanggal Lahir
                </label>
                <input type="date" id="birth_date" name="birth_date" value="{{ $user->birth_date ?? '' }}"
                  class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                @error('birth_date')
                  <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
              </div>

              <!-- Gender -->
              <div class="mb-6">
                <label for="gender" class="mb-2 block text-sm font-semibold text-gray-900">
                  Jenis Kelamin
                </label>
                <select id="gender" name="gender"
                  class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                  <option value="">-- Pilih --</option>
                  <option value="male" {{ $user->gender === 'male' ? 'selected' : '' }}>Laki-laki</option>
                  <option value="female" {{ $user->gender === 'female' ? 'selected' : '' }}>Perempuan</option>
                </select>
                @error('gender')
                  <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
              </div>

              <!-- Role -->
              <div class="mb-6">
                <label for="role" class="mb-2 block text-sm font-semibold text-gray-900">
                  Role <span class="text-red-500">*</span>
                </label>
                <select id="role" name="role" required
                  class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                  <option value="user" {{ $user->role === 'user' ? 'selected' : '' }}>User</option>
                  <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>Admin</option>
                </select>
                @error('role')
                  <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
              </div>

              <!-- Status -->
              <div class="mb-6">
                <label
                  class="flex cursor-pointer items-center gap-3 rounded-lg border border-gray-300 p-4 hover:bg-gray-50">
                  <input type="checkbox" name="is_active" value="1" {{ $user->is_active ? 'checked' : '' }}
                    class="h-4 w-4 rounded text-blue-600">
                  <span class="font-semibold text-gray-900">Akun Aktif</span>
                </label>
                @error('is_active')
                  <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
              </div>

              <!-- Form Actions -->
              <div class="flex gap-4 border-t border-gray-200 pt-6">
                <button type="submit"
                  class="rounded-lg bg-blue-600 px-6 py-2 font-semibold text-white transition hover:bg-blue-700">
                  Simpan Perubahan
                </button>
                <a href="{{ route('admin.users.index') }}"
                  class="rounded-lg bg-gray-200 px-6 py-2 font-semibold text-gray-900 transition hover:bg-gray-300">
                  Batal
                </a>
              </div>
            </form>
          </div>
        </div>

        <!-- Sidebar Stats -->
        <div class="col-span-1">
          <!-- Status Card -->
          <div class="mb-6 rounded-lg bg-white p-6 shadow-md">
            <h3 class="mb-4 text-sm font-semibold text-gray-900">Status User</h3>
            <div class="space-y-3">
              <div>
                <p class="text-xs text-gray-600">Role</p>
                <p class="text-sm font-semibold">
                  <span
                    class="{{ $user->role === 'admin' ? 'bg-red-100 text-red-800' : 'bg-blue-100 text-blue-800' }} inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium">
                    {{ ucfirst($user->role) }}
                  </span>
                </p>
              </div>
              <div>
                <p class="text-xs text-gray-600">Status</p>
                <p class="text-sm font-semibold">
                  <span
                    class="{{ $user->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }} inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium">
                    {{ $user->is_active ? 'Aktif' : 'Tidak Aktif' }}
                  </span>
                </p>
              </div>
              <div class="border-t border-gray-200 pt-3">
                <p class="text-xs text-gray-600">Bergabung</p>
                <p class="text-sm font-semibold">{{ $user->created_at->format('d M Y') }}</p>
              </div>
            </div>
          </div>

          <!-- Stats Card -->
          <div class="rounded-lg bg-white p-6 shadow-md">
            <h3 class="mb-4 text-sm font-semibold text-gray-900">Aktivitas</h3>
            <div class="space-y-3">
              <div class="flex items-center justify-between">
                <p class="text-xs text-gray-600">Paket Dibeli</p>
                <p class="text-lg font-bold text-blue-600">{{ $user->userPackages()->count() }}</p>
              </div>
              <div class="flex items-center justify-between">
                <p class="text-xs text-gray-600">Tryout Selesai</p>
                <p class="text-lg font-bold text-green-600">
                  {{ $user->tryouts()->where('status', 'completed')->count() }}</p>
              </div>
              <div class="flex items-center justify-between">
                <p class="text-xs text-gray-600">Pembayaran</p>
                <p class="text-lg font-bold text-yellow-600">{{ $user->payments()->count() }}</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection
