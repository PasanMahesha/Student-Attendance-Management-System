@props(['title' => null])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-slate-50">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ? "$title · " : '' }}{{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full text-slate-800 antialiased">
@auth
    @php($isSuperAdmin = auth()->user()->isSuperAdmin())
    @php($nav = array_filter([
        ['label' => 'Home', 'route' => 'home', 'active' => ['home', 'students.*']],
        ['label' => 'Scan QR', 'route' => 'scan.index', 'active' => 'scan.*'],
        $isSuperAdmin ? ['label' => 'Batches', 'route' => 'batches.index', 'active' => 'batches.*'] : null,
        $isSuperAdmin ? ['label' => 'Admins', 'route' => 'admins.index', 'active' => 'admins.*'] : null,
    ]))

    <header x-data="{ open: false }" class="sticky top-0 z-30 border-b border-slate-200 bg-white/95 backdrop-blur">
        <div class="mx-auto flex h-16 max-w-5xl items-center justify-between px-4">
            <a href="{{ route('home') }}" class="text-lg font-bold text-emerald-700">{{ config('app.name') }}</a>

            <nav class="hidden items-center gap-1 md:flex">
                @foreach ($nav as $item)
                    <a href="{{ route($item['route']) }}"
                       @class(['rounded-lg px-3 py-2 text-sm font-medium', 'bg-emerald-50 text-emerald-700' => request()->routeIs($item['active']), 'text-slate-600 hover:bg-slate-100' => ! request()->routeIs($item['active'])])>
                        {{ $item['label'] }}
                    </a>
                @endforeach

                <div x-data="{ menu: false }" class="relative ml-3">
                    <button type="button" @click="menu = !menu" @click.outside="menu = false" class="flex items-center gap-2 rounded-lg px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100">
                        {{ auth()->user()->name }}
                        <span class="rounded bg-slate-100 px-1.5 py-0.5 text-xs text-slate-500">{{ auth()->user()->role->label() }}</span>
                    </button>
                    <div x-cloak x-show="menu" x-transition class="absolute right-0 mt-2 w-48 rounded-xl border border-slate-200 bg-white py-1 shadow-lg">
                        @if ($isSuperAdmin)
                            <a href="{{ route('password.edit') }}" class="block px-4 py-2 text-sm hover:bg-slate-50">Change password</a>
                        @endif
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="block w-full px-4 py-2 text-left text-sm text-rose-600 hover:bg-slate-50">Log out</button>
                        </form>
                    </div>
                </div>
            </nav>

            <button type="button" @click="open = !open" class="rounded-lg p-2 text-slate-600 hover:bg-slate-100 md:hidden" aria-label="Menu">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path x-show="!open" stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16"/>
                    <path x-cloak x-show="open" stroke-linecap="round" d="M6 6l12 12M18 6L6 18"/>
                </svg>
            </button>
        </div>

        <nav x-cloak x-show="open" x-transition class="border-t border-slate-200 px-4 pb-4 md:hidden">
            <p class="py-3 text-sm text-slate-500">{{ auth()->user()->name }} · {{ auth()->user()->role->label() }}</p>
            @foreach ($nav as $item)
                <a href="{{ route($item['route']) }}"
                   @class(['block rounded-lg px-3 py-2.5 font-medium', 'bg-emerald-50 text-emerald-700' => request()->routeIs($item['active']), 'text-slate-700' => ! request()->routeIs($item['active'])])>
                    {{ $item['label'] }}
                </a>
            @endforeach
            @if ($isSuperAdmin)
                <a href="{{ route('password.edit') }}" class="block rounded-lg px-3 py-2.5 font-medium text-slate-700">Change password</a>
            @endif
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="block w-full rounded-lg px-3 py-2.5 text-left font-medium text-rose-600">Log out</button>
            </form>
        </nav>
    </header>
@endauth

    <main class="mx-auto max-w-5xl px-4 py-6">
        @foreach (['success' => 'border-emerald-200 bg-emerald-50 text-emerald-800', 'error' => 'border-rose-200 bg-rose-50 text-rose-800'] as $key => $classes)
            @if (session($key))
                <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 6000)" class="mb-4 flex items-start justify-between gap-3 rounded-xl border px-4 py-3 text-sm {{ $classes }}">
                    <span>{{ session($key) }}</span>
                    <button type="button" @click="show = false" class="font-bold" aria-label="Dismiss">&times;</button>
                </div>
            @endif
        @endforeach

        {{ $slot }}
    </main>
</body>
</html>
