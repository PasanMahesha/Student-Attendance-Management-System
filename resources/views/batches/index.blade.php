<x-layouts.app title="Batches">
    <div class="mx-auto max-w-lg">
        <h1 class="mb-4 text-2xl font-bold">Manage Batches</h1>

        <form method="POST" action="{{ route('batches.store') }}" class="card mb-6">
            @csrf
            <x-field name="name" label="New batch name" placeholder="e.g. 2030 Batch" required />
            <button class="btn-primary mt-4 w-full">Add batch</button>
        </form>

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <ul class="divide-y divide-slate-100">
                @forelse ($batches as $batch)
                    <li class="flex items-center justify-between gap-3 px-4 py-3">
                        <a href="{{ route('students.index', ['batch' => $batch->id]) }}" class="min-w-0 hover:underline">
                            <p class="truncate font-semibold">{{ $batch->name }}</p>
                            <p class="text-sm text-slate-500">{{ $batch->students_count }} {{ Str::plural('student', $batch->students_count) }}</p>
                        </a>

                        <form method="POST" action="{{ route('batches.destroy', $batch) }}"
                              onsubmit="return confirm('Remove {{ addslashes($batch->name) }}?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn-secondary text-rose-600" @disabled($batch->students_count > 0)
                                    title="{{ $batch->students_count > 0 ? 'Move or remove its students first' : 'Remove batch' }}">
                                Remove
                            </button>
                        </form>
                    </li>
                @empty
                    <li class="px-4 py-8 text-center text-slate-500">No batches yet.</li>
                @endforelse
            </ul>
        </div>

        <p class="mt-3 text-sm text-slate-500">A batch can only be removed when it has no students. Move students to another batch with Edit Personal Info.</p>
    </div>
</x-layouts.app>
