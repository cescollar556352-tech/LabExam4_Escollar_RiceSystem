<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rice System - @yield('title', 'Dashboard')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100 font-sans">

<div class="flex h-screen overflow-hidden">
    {{-- Sidebar --}}
    <aside class="w-64 bg-green-900 text-white flex flex-col flex-shrink-0">
        <div class="p-5 border-b border-green-700">
            <div class="flex items-center gap-3">
                <i class="fas fa-seedling text-2xl text-green-300"></i>
                <div>
                    <h1 class="text-lg font-bold">Rice System</h1>
                    <p class="text-xs text-green-400">Management System</p>
                </div>
            </div>
        </div>

        <nav class="flex-1 p-4 space-y-1">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg {{ request()->routeIs('dashboard') ? 'bg-green-700' : 'hover:bg-green-800' }}">
                <i class="fas fa-chart-line w-5"></i> Dashboard
            </a>
            <a href="{{ route('menus.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg {{ request()->routeIs('menus.*') ? 'bg-green-700' : 'hover:bg-green-800' }}">
                <i class="fas fa-bowl-rice w-5"></i> Rice Products
            </a>
            <a href="{{ route('orders.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg {{ request()->routeIs('orders.*') ? 'bg-green-700' : 'hover:bg-green-800' }}">
                <i class="fas fa-clipboard-list w-5"></i> Orders
            </a>
            <a href="{{ route('payments.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg {{ request()->routeIs('payments.index') || request()->routeIs('payments.show') ? 'bg-green-700' : 'hover:bg-green-800' }}">
                <i class="fas fa-money-bill-wave w-5"></i> Payments
            </a>
            <a href="{{ route('payments.history') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg {{ request()->routeIs('payments.history') ? 'bg-green-700' : 'hover:bg-green-800' }}">
                <i class="fas fa-history w-5"></i> Transaction History
            </a>
        </nav>

        <div class="p-4 border-t border-green-700">
            <div class="text-sm text-green-300 mb-2">{{ auth()->user()->name }}</div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="flex items-center gap-2 text-sm text-green-400 hover:text-white">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </button>
            </form>
        </div>
    </aside>

    {{-- Main Content --}}
    <div class="flex-1 flex flex-col overflow-hidden">
        <header class="bg-white shadow-sm px-6 py-4 flex items-center justify-between">
            <h2 class="text-xl font-semibold text-gray-800">@yield('title', 'Dashboard')</h2>
            <span class="text-sm text-gray-500">{{ now()->format('F d, Y') }}</span>
        </header>

        <main class="flex-1 overflow-y-auto p-6">
            @if(session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg flex items-center gap-2">
                    <i class="fas fa-check-circle"></i> {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg flex items-center gap-2">
                    <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

@stack('scripts')
</body>
</html>
