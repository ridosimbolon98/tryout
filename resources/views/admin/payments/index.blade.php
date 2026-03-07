@extends('layouts.admin')

@section('title', 'Kelola Pembayaran')

@section('content')
  <div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-900">Kelola Pembayaran</h1>
  </div>

  <div class="overflow-x-auto rounded-lg bg-white shadow-md">
    <table class="w-full text-sm">
      <thead class="border-b bg-gray-100">
        <tr>
          <th class="px-6 py-4 text-left font-semibold">Invoice</th>
          <th class="px-6 py-4 text-left font-semibold">User</th>
          <th class="px-6 py-4 text-left font-semibold">Paket</th>
          <th class="px-6 py-4 text-left font-semibold">Jumlah</th>
          <th class="px-6 py-4 text-left font-semibold">Status</th>
          <th class="px-6 py-4 text-left font-semibold">Tanggal</th>
          <th class="px-6 py-4 text-left font-semibold">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($payments as $payment)
          <tr class="border-b hover:bg-gray-50">
            <td class="px-6 py-4 font-mono text-xs">{{ substr($payment->invoice_number, -8) }}</td>
            <td class="px-6 py-4">{{ $payment->user->name }}</td>
            <td class="px-6 py-4">{{ $payment->package->name }}</td>
            <td class="px-6 py-4 font-semibold">Rp{{ number_format($payment->total_amount, 0, ',', '.') }}</td>
            <td class="px-6 py-4">
              <span
                class="{{ $payment->status === 'completed' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }} rounded px-2 py-1 text-xs font-semibold">
                {{ ucfirst($payment->status) }}
              </span>
            </td>
            <td class="px-6 py-4 text-xs text-gray-600">{{ $payment->created_at->format('d M Y H:i') }}</td>
            <td class="space-x-2 px-6 py-4">
              <a href="{{ route('admin.payments.show', $payment) }}" class="text-blue-600 hover:text-blue-800">Detail</a>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>

  <div class="mt-6">
    {{ $payments->links('pagination::tailwind') }}
  </div>
@endsection
