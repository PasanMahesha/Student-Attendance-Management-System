<x-layouts.app title="Edit Personal Info">
    <div class="mx-auto max-w-lg">
        <h1 class="mb-4 text-2xl font-bold">Edit Personal Info</h1>

        <form method="POST" action="{{ route('students.update', $student) }}" class="card">
            @csrf
            @method('PUT')
            @include('students._form')

            <div class="mt-6 flex gap-3">
                <button class="btn-primary flex-1">Save</button>
                <a href="{{ route('students.show', $student) }}" class="btn-secondary flex-1">Cancel</a>
            </div>
        </form>
    </div>
</x-layouts.app>
