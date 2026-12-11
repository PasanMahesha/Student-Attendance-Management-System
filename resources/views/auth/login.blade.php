<x-layouts.app title="Log in">
    <div class="flex min-h-[80vh] items-center justify-center">
        <div class="card w-full max-w-sm">
            <h1 class="text-center text-2xl font-bold text-emerald-700">{{ config('app.name') }}</h1>
            <p class="mt-1 text-center text-sm text-slate-500">Log in with your admin account</p>

            <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-4">
                @csrf
                <x-field name="email" label="Email" type="email" required autofocus autocomplete="username" />
                <x-field name="password" label="Password" type="password" required autocomplete="current-password" />

                <label class="flex items-center gap-2 text-sm text-slate-600">
                    <input type="checkbox" name="remember" class="rounded border-slate-300 text-emerald-600">
                    Remember me
                </label>

                <button class="btn-primary w-full">Log in</button>
            </form>
        </div>
    </div>
</x-layouts.app>
