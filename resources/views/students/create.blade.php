<x-layouts.app title="Register New Student">
    <div class="mx-auto max-w-lg">
        <h1 class="mb-4 text-2xl font-bold">Register New Student</h1>

        <form method="POST" action="{{ route('students.store') }}" class="card">
            @csrf
            @include('students._form')

            <p class="mt-4 text-sm text-slate-500">A unique QR code will be generated and emailed to the student and the super admin.</p>

            <div class="mt-6 flex gap-3">
                <button class="btn-primary flex-1">Register</button>
                <a href="{{ route('students.index', array_filter(['batch' => $student->batch_id])) }}" class="btn-secondary flex-1">Cancel</a>
            </div>
        </form>
    </div>
</x-layouts.app>
