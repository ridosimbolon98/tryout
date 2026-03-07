@extends('layouts.admin')

@section('title', 'Kelola Soal')

@section('content')
  <div class="mb-8 flex items-center justify-between">
    <h1 class="text-3xl font-bold text-gray-900">Kelola Soal</h1>
    <a href="{{ route('admin.questions.create') }}"
      class="rounded-lg bg-blue-600 px-4 py-2 font-semibold text-white hover:bg-blue-700">
      + Tambah Soal
    </a>
  </div>

  <div class="overflow-x-auto rounded-lg bg-white shadow-md">
    <table class="w-full text-sm">
      <thead class="border-b bg-gray-100">
        <tr>
          <th class="px-6 py-4 text-left font-semibold">No</th>
          <th class="px-6 py-4 text-left font-semibold">Pertanyaan</th>
          <th class="px-6 py-4 text-left font-semibold">Paket</th>
          <th class="px-6 py-4 text-left font-semibold">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($questions as $question)
          <tr class="border-b hover:bg-gray-50">
            <td class="px-6 py-4">{{ $question->number }}</td>
            <td class="px-6 py-4">
              <div class="flex items-center gap-2">
                <span>{{ Str::limit($question->question_text, 50) }}</span>
                @if ($question->image_path)
                  <span class="rounded bg-blue-100 px-2 py-0.5 text-xs font-semibold text-blue-700">IMG</span>
                @endif
              </div>
            </td>
            <td class="px-6 py-4 text-sm">{{ $question->package->name }}</td>
            <td class="space-x-2 px-6 py-4">
              <a href="{{ route('admin.questions.edit', $question) }}" class="text-blue-600 hover:text-blue-800">Edit</a>
              <form method="POST" action="{{ route('admin.questions.destroy', $question) }}" class="inline"
                onsubmit="return confirm('Yakin?')">
                @csrf @method('DELETE')
                <button class="text-red-600 hover:text-red-800">Hapus</button>
              </form>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>

  <div class="mt-6">
    {{ $questions->links('pagination::tailwind') }}
  </div>
@endsection
