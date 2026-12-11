<x-layouts.app title="Edit Admin">
    <div class="mx-auto max-w-lg">
        <h1 class="mb-4 text-2xl font-bold">Edit Personal Info</h1>

        <form method="POST" action="{{ route('admins.update', $admin) }}" class="card">
            @csrf
            @method('PUT')
            @include('admins._form')

            <div class="mt-6 flex gap-3">
                <button class="btn-primary flex-1">Save</button>
                <a href="{{ route('admins.show', $admin) }}" class="btn-secondary flex-1">Cancel</a>
            </div>
        </form>
    </div>
</x-layouts.app>
