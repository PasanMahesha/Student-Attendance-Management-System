<x-layouts.app :title="$batch?->name ?? 'All Students'">
    <a href="{{ route('home') }}" class="mb-4 inline-block text-sm text-slate-500 hover:text-slate-800">&larr; Batches</a>

    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold">{{ $batch?->name ?? 'All Students' }}</h1>
            <p class="text-sm text-slate-500">Student list · payment status for {{ now()->format('F Y') }}</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('scan.index') }}" class="btn-secondary">Scan QR</a>
            <a href="{{ route('students.create', array_filter(['batch' => $batch?->id])) }}" class="btn-primary">Add new student</a>
        </div>
    </div>

    <form method="GET" class="mb-4 flex flex-col gap-2 sm:flex-row">
        @if ($batch)
            <input type="hidden" name="batch" value="{{ $batch->id }}">
        @endif
        <input type="search" name="q" value="{{ $search }}" placeholder="Search name, email or contact no" class="input sm:flex-1">
        <select name="sort" onchange="this.form.submit()" class="input sm:w-48" aria-label="Sort">
            @foreach ($sorts as $value => $label)
                <option value="{{ $value }}" @selected($sort === $value)>Sort: {{ $label }}</option>
            @endforeach
        </select>
        <button class="btn-secondary sm:hidden">Search</button>
    </form>

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <ul class="divide-y divide-slate-100">
            @forelse ($students as $student)
                <li>
                    <a href="{{ route('students.show', $student) }}" class="flex items-center justify-between gap-3 px-4 py-4 hover:bg-slate-50">
                        <div class="min-w-0">
                            <p class="truncate font-semibold text-slate-900">{{ $student->name }}</p>
                            <p class="truncate text-sm text-slate-500">{{ $student->contact_no }}@unless ($batch) · {{ $student->batch?->name }}@endunless</p>
                        </div>
                        @if ($student->is_paid)
                            <span class="badge-paid">Paid</span>
                        @else
                            <span class="badge-unpaid">Unpaid</span>
                        @endif
                    </a>
                </li>
            @empty
                <li class="px-4 py-10 text-center text-slate-500">
                    {{ $search !== '' ? 'No students match your search.' : 'No students in this list yet.' }}
                </li>
            @endforelse
        </ul>
    </div>

    <div class="mt-4">{{ $students->links() }}</div>
</x-layouts.app>
