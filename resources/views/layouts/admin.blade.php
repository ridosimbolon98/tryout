<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title') - Admin Panel</title>
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100">
  <!-- Navbar -->
  <nav class="sticky top-0 z-50 bg-gray-800 p-4 text-white">
    <div class="mx-auto flex max-w-7xl items-center justify-between">
      <a href="{{ route('admin.dashboard') }}" class="text-2xl font-bold">🎓 TryOut Admin</a>
      <div class="flex items-center space-x-4">
        <a href="/" class="hover:text-gray-300">← Kembali ke Home</a>
        <form method="POST" action="{{ route('logout') }}" class="inline">
          @csrf
          <button type="submit" class="hover:text-gray-300">Logout</button>
        </form>
      </div>
    </div>
  </nav>

  <!-- Sidebar & Main Content -->
  <div class="flex">
    <!-- Sidebar -->
    <aside class="min-h-screen w-64 bg-white shadow-md">
      <div class="p-6">
        <h3 class="mb-6 font-bold text-gray-900">Menu Admin</h3>
        <nav class="space-y-2">
          <a href="{{ route('admin.dashboard') }}" class="block rounded px-4 py-2 hover:bg-gray-100">📊 Dashboard</a>
          <div class="px-4 py-2 text-xs font-bold uppercase text-gray-600">Master Data</div>
          <a href="{{ route('admin.categories.index') }}"
            class="ml-4 block rounded px-4 py-2 text-sm hover:bg-gray-100">📂 Kategori</a>
          <a href="{{ route('admin.packages.index') }}"
            class="ml-4 block rounded px-4 py-2 text-sm hover:bg-gray-100">📦 Paket</a>
          <a href="{{ route('admin.questions.index') }}"
            class="ml-4 block rounded px-4 py-2 text-sm hover:bg-gray-100">❓ Soal</a>
          <a href="{{ route('admin.answers.index') }}" class="ml-4 block rounded px-4 py-2 text-sm hover:bg-gray-100">✓
            Jawaban</a>
          <div class="px-4 py-2 text-xs font-bold uppercase text-gray-600">Pengguna</div>
          <a href="{{ route('admin.users.index') }}" class="ml-4 block rounded px-4 py-2 text-sm hover:bg-gray-100">👥
            User</a>
          <a href="{{ route('admin.payments.index') }}"
            class="ml-4 block rounded px-4 py-2 text-sm hover:bg-gray-100">💳 Pembayaran</a>
          <a href="{{ route('admin.user-packages.index') }}"
            class="ml-4 block rounded px-4 py-2 text-sm hover:bg-gray-100">🧾 Paket User</a>
          <a href="{{ route('admin.tryout-history.index') }}"
            class="ml-4 block rounded px-4 py-2 text-sm hover:bg-gray-100">🏆 History Ranking</a>
        </nav>
      </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 p-8">
      @if (session('success'))
        <div class="mb-6 rounded border border-green-400 bg-green-100 px-4 py-3 text-green-700">
          {{ session('success') }}
        </div>
      @endif

      @if ($errors->any())
        <div class="mb-6 rounded border border-red-400 bg-red-100 px-4 py-3 text-red-700">
          <ul>
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      @yield('content')
    </main>
  </div>
</body>

</html>
