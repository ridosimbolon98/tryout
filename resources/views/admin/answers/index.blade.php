@extends('layouts.admin')

@section('title', 'Kelola Jawaban')

@section('content')
  <div class="mb-8 flex items-center justify-between">
    <h1 class="text-3xl font-bold text-gray-900">Kelola Jawaban</h1>
    <a href="{{ route('admin.answers.create') }}"
      class="rounded-lg bg-blue-600 px-4 py-2 font-semibold text-white hover:bg-blue-700">
      + Tambah Jawaban
    </a>
  </div>

  <div class="overflow-x-auto rounded-lg bg-white shadow-md">
    <table class="w-full text-sm">
      <thead class="border-b bg-gray-100">
        <tr>
          <th class="px-6 py-4 text-left font-semibold">Soal</th>
          <th class="px-6 py-4 text-left font-semibold">Opsi</th>
          <th class="px-6 py-4 text-left font-semibold">Jawaban</th>
          <th class="px-6 py-4 text-left font-semibold">Poin</th>
          <th class="px-6 py-4 text-left font-semibold">Benar?</th>
          <th class="px-6 py-4 text-left font-semibold">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($answers as $answer)
          <tr class="border-b hover:bg-gray-50">
            <td class="px-6 py-4 text-xs">{{ Str::limit($answer->question->question_text, 30) }}</td>
            <td class="px-6 py-4 font-semibold">{{ $answer->option }}</td>
            <td class="px-6 py-4">
              <div class="flex items-center gap-2">
                <span>{{ Str::limit($answer->answer_text, 50) }}</span>
                @if ($answer->image_path)
                  <span class="rounded bg-blue-100 px-2 py-0.5 text-xs font-semibold text-blue-700">IMG</span>
                @endif
              </div>
            </td>
            <td class="px-6 py-4 font-semibold">{{ $answer->score_value }}</td>
            <td class="px-6 py-4">
              <span
                class="{{ $answer->is_correct ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }} rounded px-2 py-1 text-xs font-semibold">
                {{ $answer->is_correct ? '✓ Ya' : '✗ Tidak' }}
              </span>
            </td>
            <td class="space-x-2 px-6 py-4">
              <a href="{{ route('admin.answers.edit', $answer) }}" class="text-blue-600 hover:text-blue-800">Edit</a>
              <form method="POST" action="{{ route('admin.answers.destroy', $answer) }}" class="inline"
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
    {{ $answers->links('pagination::tailwind') }}
  </div>
@endsection
