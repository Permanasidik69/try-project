<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'POS Dashboard')</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
    @stack('styles')
    @stack('head')
</head>
<body class="min-h-screen bg-slate-50 text-slate-900">
    <div class="min-h-screen flex">
        <aside class="hidden w-72 flex-col border-r border-slate-200 bg-white px-4 py-6 lg:flex">
            <div class="mb-10 flex items-center gap-3">
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-slate-900 text-white">V</div>
                <div>
                    <p class="text-sm font-semibold text-slate-900">Visval POS</p>
                    <p class="text-xs text-slate-500">Dashboard & inventory</p>
                </div>
            </div>

            @php $currentRoute = Route::currentRouteName(); @endphp
            <nav class="space-y-1">
                <a href="{{ route('dashboard') }}" class="block rounded-2xl px-4 py-3 text-sm font-medium transition hover:bg-slate-100 {{ $currentRoute === 'dashboard' ? 'bg-slate-100 text-slate-900' : 'text-slate-600' }}">Dashboard</a>
                <a href="{{ route('pos.index') }}" class="block rounded-2xl px-4 py-3 text-sm font-medium transition hover:bg-slate-100 {{ $currentRoute === 'pos.index' || $currentRoute === 'pos.fullscreen' ? 'bg-slate-100 text-slate-900' : 'text-slate-600' }}">Point of Sales</a>
                <a href="{{ route('orders.index') }}" class="block rounded-2xl px-4 py-3 text-sm font-medium transition hover:bg-slate-100 {{ $currentRoute === 'orders.index' ? 'bg-slate-100 text-slate-900' : 'text-slate-600' }}">OMS</a>
                <a href="{{ route('inventory.index') }}" class="block rounded-2xl px-4 py-3 text-sm font-medium transition hover:bg-slate-100 {{ $currentRoute === 'inventory.index' || $currentRoute === 'inventory.edit' ? 'bg-slate-100 text-slate-900' : 'text-slate-600' }}">Inventory</a>
            </nav>

            <div class="mt-auto rounded-3xl bg-slate-50 px-4 py-4 text-sm text-slate-600">
                <p class="font-semibold text-slate-900">Menu Cepat</p>
                <p class="mt-2">Akses POS, OMS, dan manajemen stok dengan cepat.</p>
            </div>
        </aside>

        <main class="flex-1 bg-slate-50">
            <div class="border-b border-slate-200 bg-white px-4 py-4 shadow-sm lg:hidden">
                <p class="text-sm font-semibold text-slate-900">Visval POS</p>
                <p class="text-xs text-slate-500">Menu sidebar tersedia di layar besar.</p>
            </div>
            <div class="px-4 py-6 sm:px-6 lg:px-8">
                @yield('content')
            </div>
        </main>
    </div>

    @stack('scripts')
</body>
</html>
