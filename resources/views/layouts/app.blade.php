<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title') - TryOut CPNS SKD/SKB</title>
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-50">
  <nav class="sticky top-0 z-40 border-b border-gray-200 bg-white/95 backdrop-blur">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
      <div class="flex h-16 items-center justify-between">
        <a href="{{ route('home') }}" class="flex items-center gap-2">
          <span class="rounded-lg bg-blue-600 px-2 py-1 text-xs font-bold tracking-wide text-white">TO</span>
          <span class="text-lg font-bold text-gray-900 sm:text-xl">TryOut CPNS</span>
        </a>

        <div class="hidden items-center gap-1 md:flex">
          <a href="{{ route('home') }}"
            class="{{ request()->routeIs('home') ? 'bg-blue-50 text-blue-700' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }} rounded-md px-3 py-2 text-sm font-semibold">
            Beranda
          </a>
          @auth
            <a href="{{ route('packages.index') }}"
              class="{{ request()->routeIs('packages.*') ? 'bg-blue-50 text-blue-700' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }} rounded-md px-3 py-2 text-sm font-semibold">
              Paket
            </a>
            <a href="{{ route('my-packages') }}"
              class="{{ request()->routeIs('my-packages') ? 'bg-blue-50 text-blue-700' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }} rounded-md px-3 py-2 text-sm font-semibold">
              Paket Saya
            </a>
            <a href="{{ route('cart.index') }}"
              class="{{ request()->routeIs('cart.*') ? 'bg-blue-50 text-blue-700' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }} rounded-md px-3 py-2 text-sm font-semibold">
              Keranjang
            </a>
          @endauth
        </div>

        <div class="hidden items-center gap-2 md:flex">
          @auth
            @if (Auth::user()->isAdmin())
              <a href="{{ route('admin.dashboard') }}"
                class="rounded-md border border-indigo-200 bg-indigo-50 px-3 py-2 text-sm font-semibold text-indigo-700 hover:bg-indigo-100">
                Admin Panel
              </a>
            @endif

            <div class="relative" id="user-menu-root">
              <button id="user-menu-button" type="button"
                class="flex items-center gap-2 rounded-md border border-gray-200 px-3 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">
                <span
                  class="inline-flex h-7 w-7 items-center justify-center rounded-full bg-blue-100 text-xs font-bold text-blue-700">
                  {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </span>
                <span class="max-w-28 truncate">{{ Auth::user()->name }}</span>
              </button>

              <div id="user-menu-dropdown"
                class="absolute right-0 z-50 mt-2 hidden w-52 rounded-lg border border-gray-200 bg-white py-2 shadow-lg">
                <a href="{{ route('dashboard') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Dashboard</a>
                <a href="{{ route('profile') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Profile</a>
                <a href="{{ route('my-packages') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Paket
                  Saya</a>
                <a href="{{ route('cart.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Keranjang</a>
                <form method="POST" action="{{ route('logout') }}" class="block">
                  @csrf
                  <button type="submit" class="w-full px-4 py-2 text-left text-sm text-red-600 hover:bg-red-50">
                    Logout
                  </button>
                </form>
              </div>
            </div>
          @else
            <a href="{{ route('login') }}"
              class="rounded-md px-3 py-2 text-sm font-semibold text-gray-600 hover:bg-gray-100 hover:text-gray-900">Login</a>
            <a href="{{ route('register') }}"
              class="rounded-md bg-blue-600 px-3 py-2 text-sm font-semibold text-white hover:bg-blue-700">Daftar</a>
          @endauth
        </div>

        <button id="mobile-menu-button" type="button"
          class="rounded-md border border-gray-200 p-2 text-gray-600 hover:bg-gray-100 hover:text-gray-900 md:hidden"
          aria-expanded="false" aria-controls="mobile-menu">
          <span class="sr-only">Open main menu</span>
          <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
            <path fill-rule="evenodd"
              d="M3 4.75A.75.75 0 013.75 4h12.5a.75.75 0 010 1.5H3.75A.75.75 0 013 4.75zM3 10a.75.75 0 01.75-.75h12.5a.75.75 0 010 1.5H3.75A.75.75 0 013 10zm0 5.25a.75.75 0 01.75-.75h12.5a.75.75 0 010 1.5H3.75a.75.75 0 01-.75-.75z"
              clip-rule="evenodd" />
          </svg>
        </button>
      </div>
    </div>

    <div id="mobile-menu" class="hidden border-t border-gray-200 bg-white md:hidden">
      <div class="space-y-1 px-4 py-3">
        <a href="{{ route('home') }}"
          class="{{ request()->routeIs('home') ? 'bg-blue-50 text-blue-700' : 'text-gray-700 hover:bg-gray-100' }} block rounded-md px-3 py-2 text-sm font-semibold">
          Beranda
        </a>
        @auth
          <a href="{{ route('dashboard') }}"
            class="{{ request()->routeIs('dashboard') ? 'bg-blue-50 text-blue-700' : 'text-gray-700 hover:bg-gray-100' }} block rounded-md px-3 py-2 text-sm font-semibold">
            Dashboard
          </a>
          <a href="{{ route('packages.index') }}"
            class="{{ request()->routeIs('packages.*') ? 'bg-blue-50 text-blue-700' : 'text-gray-700 hover:bg-gray-100' }} block rounded-md px-3 py-2 text-sm font-semibold">
            Paket
          </a>
          <a href="{{ route('my-packages') }}"
            class="{{ request()->routeIs('my-packages') ? 'bg-blue-50 text-blue-700' : 'text-gray-700 hover:bg-gray-100' }} block rounded-md px-3 py-2 text-sm font-semibold">
            Paket Saya
          </a>
          <a href="{{ route('cart.index') }}"
            class="{{ request()->routeIs('cart.*') ? 'bg-blue-50 text-blue-700' : 'text-gray-700 hover:bg-gray-100' }} block rounded-md px-3 py-2 text-sm font-semibold">
            Keranjang
          </a>
          <a href="{{ route('profile') }}"
            class="{{ request()->routeIs('profile') ? 'bg-blue-50 text-blue-700' : 'text-gray-700 hover:bg-gray-100' }} block rounded-md px-3 py-2 text-sm font-semibold">
            Profile
          </a>
          @if (Auth::user()->isAdmin())
            <a href="{{ route('admin.dashboard') }}"
              class="block rounded-md bg-indigo-50 px-3 py-2 text-sm font-semibold text-indigo-700 hover:bg-indigo-100">
              Admin Panel
            </a>
          @endif
          <form method="POST" action="{{ route('logout') }}" class="pt-2">
            @csrf
            <button type="submit"
              class="block w-full rounded-md bg-red-50 px-3 py-2 text-left text-sm font-semibold text-red-600 hover:bg-red-100">
              Logout
            </button>
          </form>
        @else
          <a href="{{ route('login') }}"
            class="block rounded-md px-3 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-100">Login</a>
          <a href="{{ route('register') }}"
            class="block rounded-md bg-blue-600 px-3 py-2 text-sm font-semibold text-white hover:bg-blue-700">Daftar</a>
        @endauth
      </div>
    </div>
  </nav>

  @if (session('success'))
    <div class="mx-auto mt-4 max-w-7xl px-4 sm:px-6 lg:px-8">
      <div class="rounded border border-green-400 bg-green-100 px-4 py-3 text-green-700">
        {{ session('success') }}
      </div>
    </div>
  @endif

  @if (session('error'))
    <div class="mx-auto mt-4 max-w-7xl px-4 sm:px-6 lg:px-8">
      <div class="rounded border border-red-400 bg-red-100 px-4 py-3 text-red-700">
        {{ session('error') }}
      </div>
    </div>
  @endif

  @yield('content')

  <script>
    (() => {
      const mobileButton = document.getElementById('mobile-menu-button');
      const mobileMenu = document.getElementById('mobile-menu');
      const userMenuButton = document.getElementById('user-menu-button');
      const userMenuDropdown = document.getElementById('user-menu-dropdown');
      const userMenuRoot = document.getElementById('user-menu-root');

      if (mobileButton && mobileMenu) {
        mobileButton.addEventListener('click', () => {
          mobileMenu.classList.toggle('hidden');
          const expanded = !mobileMenu.classList.contains('hidden');
          mobileButton.setAttribute('aria-expanded', expanded ? 'true' : 'false');
        });
      }

      if (userMenuButton && userMenuDropdown && userMenuRoot) {
        userMenuButton.addEventListener('click', () => {
          userMenuDropdown.classList.toggle('hidden');
        });

        document.addEventListener('click', (event) => {
          if (!userMenuRoot.contains(event.target)) {
            userMenuDropdown.classList.add('hidden');
          }
        });
      }
    })();
  </script>
</body>

</html>
