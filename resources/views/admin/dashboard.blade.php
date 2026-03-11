@extends('layouts.admin')

@section('title', 'Admin Dashboard')

@section('content')
  <div class="mb-8 grid grid-cols-1 gap-6 md:grid-cols-4">
    <!-- Stats Cards -->
    <div class="rounded-lg bg-white p-6 shadow-md">
      <div class="flex items-center">
        <div class="text-4xl font-bold text-blue-600">{{ $total_users }}</div>
        <div class="ml-4">
          <p class="text-gray-600">Total User</p>
        </div>
      </div>
    </div>

    <div class="rounded-lg bg-white p-6 shadow-md">
      <div class="flex items-center">
        <div class="text-4xl font-bold text-green-600">{{ $total_packages }}</div>
        <div class="ml-4">
          <p class="text-gray-600">Total Paket</p>
        </div>
      </div>
    </div>

    <div class="rounded-lg bg-white p-6 shadow-md">
      <div class="flex items-center">
        <div class="text-4xl font-bold text-purple-600">{{ $total_questions }}</div>
        <div class="ml-4">
          <p class="text-gray-600">Total Soal</p>
        </div>
      </div>
    </div>

    <div class="rounded-lg bg-white p-6 shadow-md">
      <div class="flex items-center">
        <div class="text-4xl font-bold text-orange-600">Rp{{ number_format($total_revenue, 0, ',', '.') }}</div>
        <div class="ml-4">
          <p class="text-gray-600">Total Revenue</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Master Data Management -->
  <div class="mb-8 grid grid-cols-1 gap-8 md:grid-cols-2">
    <div class="rounded-lg bg-white p-6 shadow-md">
      <h2 class="mb-4 text-2xl font-bold text-gray-900">Master Data</h2>
      <div class="space-y-2">
        <a href="{{ route('admin.categories.index') }}"
          class="block rounded bg-blue-50 p-3 text-blue-700 hover:bg-blue-100">📂 Kelola Kategori</a>
        <a href="{{ route('admin.packages.index') }}"
          class="block rounded bg-blue-50 p-3 text-blue-700 hover:bg-blue-100">📦 Kelola Paket</a>
        <a href="{{ route('admin.questions.index') }}"
          class="block rounded bg-blue-50 p-3 text-blue-700 hover:bg-blue-100">❓ Kelola Soal</a>
        <a href="{{ route('admin.answers.index') }}"
          class="block rounded bg-blue-50 p-3 text-blue-700 hover:bg-blue-100">✓ Kelola Jawaban</a>
      </div>
    </div>

    <div class="rounded-lg bg-white p-6 shadow-md">
      <h2 class="mb-4 text-2xl font-bold text-gray-900">Pengguna & Transaksi</h2>
      <div class="space-y-2">
        <a href="{{ route('admin.users.index') }}"
          class="block rounded bg-green-50 p-3 text-green-700 hover:bg-green-100">👥 Kelola User</a>
        <a href="{{ route('admin.payments.index') }}"
          class="block rounded bg-green-50 p-3 text-green-700 hover:bg-green-100">💳 Kelola Pembayaran</a>
        <a href="{{ route('admin.user-packages.index') }}"
          class="block rounded bg-green-50 p-3 text-green-700 hover:bg-green-100">🧾 Kelola Paket User</a>
        <a href="{{ route('admin.tryout-history.index') }}"
          class="block rounded bg-green-50 p-3 text-green-700 hover:bg-green-100">🏆 History Ranking Tryout</a>
      </div>
    </div>
  </div>

  <!-- Recent Users -->
  <div class="mb-8 rounded-lg bg-white p-6 shadow-md">
    <h2 class="mb-4 text-2xl font-bold text-gray-900">User Terbaru</h2>
    <div class="overflow-x-auto">
      <table class="w-full text-sm">
        <thead class="border-b">
          <tr>
            <th class="px-4 py-2 text-left">Nama</th>
            <th class="px-4 py-2 text-left">Email</th>
            <th class="px-4 py-2 text-left">Tanggal Daftar</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($recent_users as $user)
            <tr class="border-b hover:bg-gray-50">
              <td class="px-4 py-2 font-semibold">{{ $user->name }}</td>
              <td class="px-4 py-2">{{ $user->email }}</td>
              <td class="px-4 py-2">{{ $user->created_at->format('d M Y H:i') }}</td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>

  <!-- Recent Payments -->
  <div class="rounded-lg bg-white p-6 shadow-md">
    <h2 class="mb-4 text-2xl font-bold text-gray-900">Pembayaran Terbaru</h2>
    <div class="overflow-x-auto">
      <table class="w-full text-sm">
        <thead class="border-b">
          <tr>
            <th class="px-4 py-2 text-left">Invoice</th>
            <th class="px-4 py-2 text-left">User</th>
            <th class="px-4 py-2 text-left">Paket</th>
            <th class="px-4 py-2 text-left">Jumlah</th>
            <th class="px-4 py-2 text-left">Status</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($recent_payments as $payment)
            <tr class="border-b hover:bg-gray-50">
              <td class="px-4 py-2 font-mono text-xs">{{ substr($payment->invoice_number, -8) }}</td>
              <td class="px-4 py-2">{{ $payment->user->name }}</td>
              <td class="px-4 py-2">{{ $payment->package->name }}</td>
              <td class="px-4 py-2 font-semibold">Rp{{ number_format($payment->total_amount, 0, ',', '.') }}</td>
              <td class="px-4 py-2">
                <span
                  class="{{ $payment->status === 'completed' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }} inline-block rounded px-2 py-1 text-xs font-semibold">
                  {{ ucfirst($payment->status) }}
                </span>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
@endsection
