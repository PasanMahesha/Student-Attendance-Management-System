<x-layouts.app title="Register New Admin">
    <div class="mx-auto max-w-lg">
        <h1 class="mb-4 text-2xl font-bold">Register New Admin</h1>

        <form method="POST" action="{{ route('admins.store') }}" class="card">
            @csrf
            @include('admins._form')

            <div class="mt-6 flex gap-3">
                <button class="btn-primary flex-1">Register</button>
                <a href="{{ route('admins.index') }}" class="btn-secondary flex-1">Cancel</a>
            </div>
        </form>
    </div>
</x-layouts.app>
