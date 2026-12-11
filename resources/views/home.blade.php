<x-layouts.app title="Home">
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold">Batches</h1>
            <p class="text-sm text-slate-500">Payment status for {{ now()->format('F Y') }}</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('scan.index') }}" class="btn-secondary">Scan QR</a>
            <a href="{{ route('students.create') }}" class="btn-primary">Add new student</a>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($batches as $batch)
            <a href="{{ route('students.index', ['batch' => $batch->id]) }}"
               class="card block transition hover:-translate-y-0.5 hover:border-emerald-300 hover:shadow-md">
                <p class="text-xl font-bold text-emerald-700">{{ $batch->name }}</p>
                <p class="mt-1 text-sm text-slate-500">{{ $batch->students_count }} {{ Str::plural('student', $batch->students_count) }}</p>
                <div class="mt-4 flex gap-2">
                    <span class="badge-paid">{{ $batch->paid_count }} Paid</span>
                    <span class="badge-unpaid">{{ $batch->students_count - $batch->paid_count }} Unpaid</span>
                </div>
            </a>
        @endforeach

        <a href="{{ route('students.index') }}"
           class="card block border-dashed transition hover:-translate-y-0.5 hover:border-emerald-300 hover:shadow-md">
            <p class="text-xl font-bold text-slate-700">All Students</p>
            <p class="mt-1 text-sm text-slate-500">{{ $totalStudents }} {{ Str::plural('student', $totalStudents) }}</p>
            <div class="mt-4 flex gap-2">
                <span class="badge-paid">{{ $totalPaid }} Paid</span>
                <span class="badge-unpaid">{{ $totalStudents - $totalPaid }} Unpaid</span>
            </div>
        </a>
    </div>

    @if ($batches->isEmpty())
        <p class="mt-6 text-center text-slate-500">
            No batches yet.
            @can('super-admin')
                <a href="{{ route('batches.index') }}" class="font-medium text-emerald-700 hover:underline">Add a batch</a>
            @endcan
        </p>
    @endif
</x-layouts.app>
