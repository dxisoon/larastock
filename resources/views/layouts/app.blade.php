<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'LaraStock') }} — @yield('title', 'Dashboard')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 font-sans antialiased">

<div class="min-h-screen flex">

    {{-- Sidebar --}}
    <aside class="w-64 bg-gray-900 text-white flex flex-col fixed h-full z-10">
        <div class="px-6 py-5 border-b border-gray-700">
            <h1 class="text-xl font-bold text-white">📦 LaraStock</h1>
            <p class="text-xs text-gray-400 mt-1">Inventory Management</p>
        </div>

        <nav class="flex-1 px-4 py-4 space-y-1">
            <a href="{{ route('dashboard') }}"
               class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm {{ request()->routeIs('dashboard') ? 'bg-indigo-600 text-white' : 'text-gray-300 hover:bg-gray-700' }}">
                🏠 Dashboard
            </a>
            <a href="{{ route('products.index') }}"
               class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm {{ request()->routeIs('products.*') ? 'bg-indigo-600 text-white' : 'text-gray-300 hover:bg-gray-700' }}">
                📦 Products
            </a>
            <a href="{{ route('categories.index') }}"
               class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm {{ request()->routeIs('categories.*') ? 'bg-indigo-600 text-white' : 'text-gray-300 hover:bg-gray-700' }}">
                🏷️ Categories
            </a>
            <a href="{{ route('suppliers.index') }}"
               class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm {{ request()->routeIs('suppliers.*') ? 'bg-indigo-600 text-white' : 'text-gray-300 hover:bg-gray-700' }}">
                🏭 Suppliers
            </a>
            <a href="{{ route('stock-movements.index') }}"
               class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm {{ request()->routeIs('stock-movements.*') ? 'bg-indigo-600 text-white' : 'text-gray-300 hover:bg-gray-700' }}">
                🔄 Stock Movements
            </a>
            <a href="{{ route('orders.index') }}"
               class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm {{ request()->routeIs('orders.*') ? 'bg-indigo-600 text-white' : 'text-gray-300 hover:bg-gray-700' }}">
                🧾 Orders / POS
            </a>
        </nav>

        <div class="px-4 py-4 border-t border-gray-700">
            <p class="text-xs text-gray-400 mb-1">{{ Auth::user()->name }}</p>
            <span class="text-xs px-2 py-0.5 rounded-full {{ Auth::user()->isAdmin() ? 'bg-red-600' : 'bg-green-600' }} text-white">
                {{ ucfirst(Auth::user()->role) }}
            </span>
            <form method="POST" action="{{ route('logout') }}" class="mt-3">
                @csrf
                <button class="text-xs text-gray-400 hover:text-white">Sign out →</button>
            </form>
        </div>
    </aside>

    {{-- Main content --}}
    <div class="ml-64 flex-1 flex flex-col">
        <header class="bg-white border-b px-6 py-4">
            <h2 class="text-lg font-semibold text-gray-800">@yield('title', 'Dashboard')</h2>
        </header>

        <main class="flex-1 p-6">
            @if(session('success'))
                <div class="mb-4 px-4 py-3 bg-green-100 border border-green-300 text-green-800 rounded-lg text-sm">
                    {{ session('success') }}
                </div>
            @endif
            @if($errors->any())
                <div class="mb-4 px-4 py-3 bg-red-100 border border-red-300 text-red-800 rounded-lg text-sm">
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>
</body>
</html>