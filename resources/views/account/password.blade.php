<x-layouts.app title="Change password">
    <div class="mx-auto max-w-lg">
        <h1 class="mb-4 text-2xl font-bold">Change password</h1>

        <form method="POST" action="{{ route('password.update') }}" class="card space-y-4">
            @csrf
            @method('PUT')
            <x-field name="current_password" label="Current password" type="password" required autocomplete="current-password" />
            <x-field name="password" label="New password" type="password" required autocomplete="new-password" />
            <x-field name="password_confirmation" label="Confirm new password" type="password" required autocomplete="new-password" />

            <div class="flex gap-3 pt-2">
                <button class="btn-primary flex-1">Save</button>
                <a href="{{ route('home') }}" class="btn-secondary flex-1">Cancel</a>
            </div>
        </form>
    </div>
</x-layouts.app>
