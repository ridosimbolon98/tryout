@extends('layouts.admin')

@section('title', 'Detail User - ' . $user->name)

@section('content')
  <div class="p-8">
    <div class="mx-auto max-w-7xl">
      <!-- Header -->
      <div class="mb-8 flex items-center justify-between">
        <div>
          <a href="{{ route('admin.users.index') }}" class="text-sm font-semibold text-blue-600 hover:text-blue-800">
            ← Kembali ke Daftar User
          </a>
          <h1 class="mt-4 text-3xl font-bold text-gray-900">{{ $user->name }}</h1>
          <p class="mt-2 text-sm text-gray-600">{{ $user->email }}</p>
        </div>
        <a href="{{ route('admin.users.edit', $user) }}"
          class="rounded-lg bg-blue-600 px-6 py-2 font-semibold text-white transition hover:bg-blue-700">
          Edit User
        </a>
      </div>

      <!-- Info Cards Grid -->
      <div class="mb-8 grid grid-cols-4 gap-4">
        <!-- Role Card -->
        <div class="rounded-lg bg-white p-6 shadow-md">
          <div class="flex items-center gap-3">
            <div class="rounded-lg bg-red-100 p-3">
              <svg class="h-6 w-6 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                <path d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z"></path>
              </svg>
            </div>
            <div>
              <p class="text-xs text-gray-600">Role</p>
              <p class="text-sm font-bold">{{ ucfirst($user->role) }}</p>
            </div>
          </div>
        </div>

        <!-- Status Card -->
        <div class="rounded-lg bg-white p-6 shadow-md">
          <div class="flex items-center gap-3">
            <div class="{{ $user->is_active ? 'bg-green-100' : 'bg-gray-100' }} rounded-lg p-3">
              <svg class="{{ $user->is_active ? 'text-green-600' : 'text-gray-600' }} h-6 w-6" fill="currentColor"
                viewBox="0 0 20 20">
                <path fill-rule="evenodd"
                  d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                  clip-rule="evenodd"></path>
              </svg>
            </div>
            <div>
              <p class="text-xs text-gray-600">Status</p>
              <p class="text-sm font-bold">{{ $user->is_active ? 'Aktif' : 'Tidak Aktif' }}</p>
            </div>
          </div>
        </div>

        <!-- Packages Card -->
        <div class="rounded-lg bg-white p-6 shadow-md">
          <div class="flex items-center gap-3">
            <div class="rounded-lg bg-blue-100 p-3">
              <svg class="h-6 w-6 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                <path
                  d="M3 1a1 1 0 000 2h1.22l.305 1.222a.997.997 0 00.01.042l1.358 5.43-.893.892C3.74 11.846 4.632 14 6.414 14H15a1 1 0 000-2H6.414l1-1H14a1 1 0 00.894-.553l3-6A1 1 0 0017 6H6.28l-.31-1.243A1 1 0 005 3H3z">
                </path>
              </svg>
            </div>
            <div>
              <p class="text-xs text-gray-600">Paket Dibeli</p>
              <p class="text-sm font-bold">{{ $user->userPackages()->count() }}</p>
            </div>
          </div>
        </div>

        <!-- Tryouts Card -->
        <div class="rounded-lg bg-white p-6 shadow-md">
          <div class="flex items-center gap-3">
            <div class="rounded-lg bg-green-100 p-3">
              <svg class="h-6 w-6 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd"
                  d="M4 4a2 2 0 00-2 2v4a2 2 0 002 2V6h10a2 2 0 00-2-2H4zm2 6a2 2 0 012-2h8a2 2 0 012 2v4a2 2 0 01-2 2H8a2 2 0 01-2-2v-4zm6 4a2 2 0 100-4 2 2 0 000 4z"
                  clip-rule="evenodd"></path>
              </svg>
            </div>
            <div>
              <p class="text-xs text-gray-600">Tryout Selesai</p>
              <p class="text-sm font-bold">{{ $user->tryouts()->where('status', 'completed')->count() }}</p>
            </div>
          </div>
        </div>
      </div>

      <!-- User Information -->
      <div class="mb-8 grid grid-cols-3 gap-8">
        <!-- Main Info -->
        <div class="col-span-2">
          <div class="rounded-lg bg-white p-6 shadow-md">
            <h2 class="mb-6 text-lg font-bold text-gray-900">Informasi Pribadi</h2>
            <div class="grid grid-cols-2 gap-6">
              <div>
                <p class="text-xs uppercase text-gray-600">Nama Lengkap</p>
                <p class="text-sm font-semibold text-gray-900">{{ $user->name }}</p>
              </div>
              <div>
                <p class="text-xs uppercase text-gray-600">Email</p>
                <p class="text-sm font-semibold text-gray-900">{{ $user->email }}</p>
              </div>
              <div>
                <p class="text-xs uppercase text-gray-600">Nomor Telepon</p>
                <p class="text-sm font-semibold text-gray-900">{{ $user->phone ?? 'Belum diisi' }}</p>
              </div>
              <div>
                <p class="text-xs uppercase text-gray-600">Jenis Kelamin</p>
                <p class="text-sm font-semibold text-gray-900">
                  {{ $user->gender ? ucfirst($user->gender === 'male' ? 'Laki-laki' : 'Perempuan') : 'Belum diisi' }}</p>
              </div>
              <div>
                <p class="text-xs uppercase text-gray-600">Tanggal Lahir</p>
                <p class="text-sm font-semibold text-gray-900">
                  {{ $user->birth_date ? $user->birth_date->format('d M Y') : 'Belum diisi' }}</p>
              </div>
              <div>
                <p class="text-xs uppercase text-gray-600">Bergabung</p>
                <p class="text-sm font-semibold text-gray-900">{{ $user->created_at->format('d M Y') }}</p>
              </div>
            </div>
            <div class="mt-6 border-t border-gray-200 pt-6">
              <p class="text-xs uppercase text-gray-600">Alamat</p>
              <p class="text-sm font-semibold text-gray-900">{{ $user->address ?? 'Belum diisi' }}</p>
            </div>
          </div>
        </div>

        <!-- Quick Actions -->
        <div class="col-span-1">
          <div class="rounded-lg bg-white p-6 shadow-md">
            <h3 class="mb-4 text-sm font-bold text-gray-900">Aksi Cepat</h3>
            <div class="space-y-3">
              <a href="{{ route('admin.users.edit', $user) }}"
                class="block w-full rounded-lg bg-blue-600 px-4 py-2 text-center text-sm font-semibold text-white transition hover:bg-blue-700">
                Edit User
              </a>
              @if ($user->id !== auth()->id())
                <form action="{{ route('admin.users.destroy', $user) }}" method="POST"
                  onsubmit="return confirm('Yakin ingin menghapus user ini?')">
                  @csrf
                  @method('DELETE')
                  <button type="submit"
                    class="w-full rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-red-700">
                    Hapus User
                  </button>
                </form>
              @endif
            </div>
          </div>
        </div>
      </div>

      <!-- Recent Tryouts -->
      <div class="mb-8">
        <div class="overflow-hidden rounded-lg bg-white shadow-md">
          <div class="border-b border-gray-200 p-6">
            <h2 class="flex items-center gap-2 text-lg font-bold text-gray-900">
              <svg class="h-5 w-5 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd"
                  d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v2h16V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a2 2 0 012 2v2H4V9a2 2 0 012-2h8zm8 8H4v2a2 2 0 002 2h8a2 2 0 002-2v-2z"
                  clip-rule="evenodd"></path>
              </svg>
              Tryout Terbaru
            </h2>
          </div>
          <div class="overflow-x-auto">
            <table class="w-full">
              <thead class="bg-gray-50">
                <tr>
                  <th class="px-6 py-3 text-left text-xs font-semibold text-gray-900">Paket</th>
                  <th class="px-6 py-3 text-left text-xs font-semibold text-gray-900">Status</th>
                  <th class="px-6 py-3 text-left text-xs font-semibold text-gray-900">Skor</th>
                  <th class="px-6 py-3 text-left text-xs font-semibold text-gray-900">Tanggal</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-gray-200">
                @forelse($tryouts as $tryout)
                  <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 text-sm font-semibold text-gray-900">{{ $tryout->package->name }}</td>
                    <td class="px-6 py-4 text-sm">
                      <span
                        class="{{ $tryout->status === 'completed' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }} inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium">
                        {{ ucfirst($tryout->status) }}
                      </span>
                    </td>
                    <td class="px-6 py-4 text-sm font-semibold text-gray-900">
                      @if ($tryout->score > 0)
                        <span class="text-green-600">{{ round($tryout->score) }}</span>
                      @else
                        <span class="text-gray-600">-</span>
                      @endif
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ $tryout->created_at->format('d M Y H:i') }}</td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="4" class="px-6 py-8 text-center text-gray-600">Belum ada tryout</td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>
          @if ($tryouts->hasPages())
            <div class="border-t border-gray-200 px-6 py-4">
              {{ $tryouts->links() }}
            </div>
          @endif
        </div>
      </div>

      <!-- Recent Payments -->
      <div>
        <div class="overflow-hidden rounded-lg bg-white shadow-md">
          <div class="border-b border-gray-200 p-6">
            <h2 class="flex items-center gap-2 text-lg font-bold text-gray-900">
              <svg class="h-5 w-5 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                <path
                  d="M4 4a2 2 0 00-2 2v4a2 2 0 002 2V6h10a2 2 0 00-2-2H4zm2 6a2 2 0 012-2h8a2 2 0 012 2v4a2 2 0 01-2 2H8a2 2 0 01-2-2v-4zm6 4a2 2 0 100-4 2 2 0 000 4z">
                </path>
              </svg>
              Pembayaran Terbaru
            </h2>
          </div>
          <div class="overflow-x-auto">
            <table class="w-full">
              <thead class="bg-gray-50">
                <tr>
                  <th class="px-6 py-3 text-left text-xs font-semibold text-gray-900">Invoice</th>
                  <th class="px-6 py-3 text-left text-xs font-semibold text-gray-900">Paket</th>
                  <th class="px-6 py-3 text-left text-xs font-semibold text-gray-900">Jumlah</th>
                  <th class="px-6 py-3 text-left text-xs font-semibold text-gray-900">Status</th>
                  <th class="px-6 py-3 text-left text-xs font-semibold text-gray-900">Tanggal</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-gray-200">
                @forelse($payments as $payment)
                  <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 text-sm font-semibold text-gray-900">{{ $payment->invoice_number }}</td>
                    <td class="px-6 py-4 text-sm text-gray-900">{{ $payment->package->name }}</td>
                    <td class="px-6 py-4 text-sm font-semibold text-gray-900">
                      Rp{{ number_format($payment->total_amount, 0, ',', '.') }}</td>
                    <td class="px-6 py-4 text-sm">
                      <span
                        class="{{ $payment->status === 'completed' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }} inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium">
                        {{ ucfirst($payment->status) }}
                      </span>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ $payment->created_at->format('d M Y') }}</td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="5" class="px-6 py-8 text-center text-gray-600">Belum ada pembayaran</td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>
          @if ($payments->hasPages())
            <div class="border-t border-gray-200 px-6 py-4">
              {{ $payments->links() }}
            </div>
          @endif
        </div>
      </div>
    </div>
  </div>
@endsection
