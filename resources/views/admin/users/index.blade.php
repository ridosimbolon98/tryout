@extends('layouts.admin')

@section('title', 'Kelola User')

@section('content')
  <div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-900">Kelola User</h1>
  </div>

  <div class="overflow-x-auto rounded-lg bg-white shadow-md">
    <table class="w-full text-sm">
      <thead class="border-b bg-gray-100">
        <tr>
          <th class="px-6 py-4 text-left font-semibold">Nama</th>
          <th class="px-6 py-4 text-left font-semibold">Email</th>
          <th class="px-6 py-4 text-left font-semibold">Role</th>
          <th class="px-6 py-4 text-left font-semibold">Status</th>
          <th class="px-6 py-4 text-left font-semibold">Terdaftar</th>
          <th class="px-6 py-4 text-left font-semibold">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($users as $user)
          <tr class="border-b hover:bg-gray-50">
            <td class="px-6 py-4 font-semibold">{{ $user->name }}</td>
            <td class="px-6 py-4">{{ $user->email }}</td>
            <td class="px-6 py-4">
              <span
                class="{{ $user->role === 'admin' ? 'bg-purple-100 text-purple-800' : 'bg-blue-100 text-blue-800' }} rounded px-2 py-1 text-xs font-semibold">
                {{ ucfirst($user->role) }}
              </span>
            </td>
            <td class="px-6 py-4">
              <span
                class="{{ $user->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }} rounded px-2 py-1 text-xs font-semibold">
                {{ $user->is_active ? 'Aktif' : 'Nonaktif' }}
              </span>
            </td>
            <td class="px-6 py-4 text-xs text-gray-600">{{ $user->created_at->format('d M Y') }}</td>
            <td class="space-x-2 px-6 py-4">
              <a href="{{ route('admin.users.show', $user) }}" class="text-blue-600 hover:text-blue-800">Detail</a>
              <a href="{{ route('admin.users.edit', $user) }}" class="text-blue-600 hover:text-blue-800">Edit</a>
              @if ($user->id !== auth()->id())
                <form method="POST" action="{{ route('admin.users.destroy', $user) }}" class="inline"
                  onsubmit="return confirm('Yakin?')">
                  @csrf @method('DELETE')
                  <button class="text-red-600 hover:text-red-800">Hapus</button>
                </form>
              @endif
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>

  <div class="mt-6">
    {{ $users->links('pagination::tailwind') }}
  </div>
@endsection
