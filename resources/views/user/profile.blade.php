@extends('layouts.app')

@section('title', 'Profile Saya')

@section('content')
  <div class="min-h-screen bg-gray-50 px-4 py-12 sm:px-6 lg:px-8">
    <div class="mx-auto max-w-2xl">
      <div class="rounded-lg bg-white p-8 shadow-md">
        <h1 class="mb-8 text-3xl font-bold text-gray-900">Profile Saya</h1>

        @if (session('success'))
          <div class="mb-6 rounded border border-green-400 bg-green-100 px-4 py-3 text-green-700">
            {{ session('success') }}
          </div>
        @endif

        <form method="POST" action="{{ route('profile.update') }}" class="space-y-6">
          @csrf

          <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
            <div>
              <label class="mb-2 block text-sm font-bold text-gray-700">Nama Lengkap</label>
              <input type="text" name="name" value="{{ $user->name }}" required
                class="@error('name') border-red-500 @enderror w-full rounded-lg border border-gray-300 px-4 py-2 focus:border-blue-500 focus:outline-none">
              @error('name')
                <span class="text-sm text-red-500">{{ $message }}</span>
              @enderror
            </div>

            <div>
              <label class="mb-2 block text-sm font-bold text-gray-700">Email</label>
              <input type="email" name="email" value="{{ $user->email }}" required
                class="@error('email') border-red-500 @enderror w-full rounded-lg border border-gray-300 px-4 py-2 focus:border-blue-500 focus:outline-none">
              @error('email')
                <span class="text-sm text-red-500">{{ $message }}</span>
              @enderror
            </div>

            <div>
              <label class="mb-2 block text-sm font-bold text-gray-700">No. Telefon</label>
              <input type="text" name="phone" value="{{ $user->phone }}"
                class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:border-blue-500 focus:outline-none">
            </div>

            <div>
              <label class="mb-2 block text-sm font-bold text-gray-700">Tanggal Lahir</label>
              <input type="date" name="birth_date" value="{{ $user->birth_date }}"
                class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:border-blue-500 focus:outline-none">
            </div>

            <div>
              <label class="mb-2 block text-sm font-bold text-gray-700">Jenis Kelamin</label>
              <select name="gender"
                class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:border-blue-500 focus:outline-none">
                <option value="">-- Pilih --</option>
                <option value="male" {{ $user->gender === 'male' ? 'selected' : '' }}>Laki-laki</option>
                <option value="female" {{ $user->gender === 'female' ? 'selected' : '' }}>Perempuan</option>
              </select>
            </div>

            <div></div>
          </div>

          <div>
            <label class="mb-2 block text-sm font-bold text-gray-700">Alamat</label>
            <textarea name="address" rows="4"
              class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:border-blue-500 focus:outline-none">{{ $user->address }}</textarea>
          </div>

          <div class="border-t pt-6">
            <button type="submit"
              class="rounded-lg bg-blue-600 px-6 py-3 font-semibold text-white transition hover:bg-blue-700">
              Simpan Perubahan
            </button>
          </div>
        </form>

        <div class="mt-8 border-t pt-8">
          <h2 class="mb-4 text-xl font-bold text-gray-900">Informasi Akun</h2>
          <div class="space-y-2 text-sm text-gray-600">
            <p>Username: <span class="font-semibold">{{ $user->email }}</span></p>
            <p>Member Sejak: <span class="font-semibold">{{ $user->created_at->format('d M Y H:i') }}</span></p>
            <p>Status: <span
                class="{{ $user->is_active ? 'text-green-600' : 'text-red-600' }} font-semibold">{{ $user->is_active ? 'Aktif' : 'Nonaktif' }}</span>
            </p>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection
