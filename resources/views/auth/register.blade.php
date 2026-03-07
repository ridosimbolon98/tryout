@extends('layouts.app')

@section('title', 'Daftar')

@section('content')
  <div
    class="flex min-h-screen items-center justify-center bg-gradient-to-br from-blue-50 to-indigo-100 px-4 py-12 sm:px-6 lg:px-8">
    <div class="w-full max-w-md rounded-lg bg-white p-8 shadow-md">
      <div class="mb-8 text-center">
        <h2 class="text-3xl font-bold text-gray-900">Daftar</h2>
        <p class="mt-2 text-gray-600">Buat akun baru untuk memulai</p>
      </div>

      <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="mb-4">
          <label for="name" class="mb-2 block text-sm font-bold text-gray-700">Nama Lengkap</label>
          <input type="text" id="name" name="name" value="{{ old('name') }}" required
            class="@error('name') border-red-500 @enderror w-full rounded-lg border border-gray-300 px-4 py-2 focus:border-blue-500 focus:outline-none">
          @error('name')
            <span class="text-sm text-red-500">{{ $message }}</span>
          @enderror
        </div>

        <div class="mb-4">
          <label for="email" class="mb-2 block text-sm font-bold text-gray-700">Email</label>
          <input type="email" id="email" name="email" value="{{ old('email') }}" required
            class="@error('email') border-red-500 @enderror w-full rounded-lg border border-gray-300 px-4 py-2 focus:border-blue-500 focus:outline-none">
          @error('email')
            <span class="text-sm text-red-500">{{ $message }}</span>
          @enderror
        </div>

        <div class="mb-4">
          <label for="phone" class="mb-2 block text-sm font-bold text-gray-700">No. Telefon</label>
          <input type="text" id="phone" name="phone" value="{{ old('phone') }}"
            class="@error('phone') border-red-500 @enderror w-full rounded-lg border border-gray-300 px-4 py-2 focus:border-blue-500 focus:outline-none">
          @error('phone')
            <span class="text-sm text-red-500">{{ $message }}</span>
          @enderror
        </div>

        <div class="mb-4">
          <label for="password" class="mb-2 block text-sm font-bold text-gray-700">Password</label>
          <input type="password" id="password" name="password" required
            class="@error('password') border-red-500 @enderror w-full rounded-lg border border-gray-300 px-4 py-2 focus:border-blue-500 focus:outline-none">
          @error('password')
            <span class="text-sm text-red-500">{{ $message }}</span>
          @enderror
        </div>

        <div class="mb-6">
          <label for="password_confirmation" class="mb-2 block text-sm font-bold text-gray-700">Konfirmasi
            Password</label>
          <input type="password" id="password_confirmation" name="password_confirmation" required
            class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:border-blue-500 focus:outline-none">
        </div>

        <button type="submit"
          class="w-full rounded-lg bg-blue-600 px-4 py-2 font-bold text-white transition duration-200 hover:bg-blue-700">
          Daftar
        </button>
      </form>

      <div class="mt-4 text-center">
        <p class="text-gray-600">Sudah punya akun? <a href="{{ route('login') }}"
            class="text-blue-600 hover:text-blue-700">Login di sini</a></p>
      </div>
    </div>
  </div>
@endsection
