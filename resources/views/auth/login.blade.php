@extends('layouts.app')

@section('title', 'Login')

@section('content')
  <div
    class="flex min-h-screen items-center justify-center bg-gradient-to-br from-blue-50 to-indigo-100 px-4 py-12 sm:px-6 lg:px-8">
    <div class="w-full max-w-md rounded-lg bg-white p-8 shadow-md">
      <div class="mb-8 text-center">
        <h2 class="text-3xl font-bold text-gray-900">Login</h2>
        <p class="mt-2 text-gray-600">Selamat datang kembali</p>
      </div>

      <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="mb-4">
          <label for="email" class="mb-2 block text-sm font-bold text-gray-700">Email</label>
          <input type="email" id="email" name="email" value="{{ old('email') }}" required
            class="@error('email') border-red-500 @enderror w-full rounded-lg border border-gray-300 px-4 py-2 focus:border-blue-500 focus:outline-none">
          @error('email')
            <span class="text-sm text-red-500">{{ $message }}</span>
          @enderror
        </div>

        <div class="mb-6">
          <label for="password" class="mb-2 block text-sm font-bold text-gray-700">Password</label>
          <input type="password" id="password" name="password" required
            class="@error('password') border-red-500 @enderror w-full rounded-lg border border-gray-300 px-4 py-2 focus:border-blue-500 focus:outline-none">
          @error('password')
            <span class="text-sm text-red-500">{{ $message }}</span>
          @enderror
        </div>

        <div class="mb-6">
          <label class="flex items-center">
            <input type="checkbox" name="remember" class="rounded border-gray-300 text-blue-600 shadow-sm">
            <span class="ml-2 text-sm text-gray-600">Remember me</span>
          </label>
        </div>

        <button type="submit"
          class="w-full rounded-lg bg-blue-600 px-4 py-2 font-bold text-white transition duration-200 hover:bg-blue-700">
          Login
        </button>
      </form>

      <div class="mt-4 text-center">
        <p class="text-gray-600">Belum punya akun? <a href="{{ route('register') }}"
            class="text-blue-600 hover:text-blue-700">Daftar di sini</a></p>
      </div>
    </div>
  </div>
@endsection
