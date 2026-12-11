<x-layouts.app :title="$student->name">
    <a href="{{ route('students.index', ['batch' => $student->batch_id]) }}" class="mb-4 inline-block text-sm text-slate-500 hover:text-slate-800">&larr; {{ $student->batch?->name ?? 'Student list' }}</a>

    <div class="mb-5 flex flex-wrap items-center gap-3">
        <h1 class="text-2xl font-bold">{{ $student->name }}</h1>
        <span class="{{ $isPaid ? 'badge-paid' : 'badge-unpaid' }}">{{ $isPaid ? 'Paid' : 'Unpaid' }} · {{ now()->format('F') }}</span>
    </div>

    <div class="grid gap-6 lg:grid-cols-3">
        <section class="card lg:col-span-1">
            <h2 class="mb-4 text-lg font-semibold text-emerald-700">Personal Information</h2>

            <dl class="space-y-3 text-sm">
                <div>
                    <dt class="text-slate-500">Batch</dt>
                    <dd class="font-medium">{{ $student->batch?->name ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-slate-500">Contact No</dt>
                    <dd class="font-medium"><a href="tel:{{ $student->contact_no }}" class="hover:underline">{{ $student->contact_no }}</a></dd>
                </div>
                <div>
                    <dt class="text-slate-500">Email</dt>
                    <dd class="break-all font-medium"><a href="mailto:{{ $student->email }}" class="hover:underline">{{ $student->email }}</a></dd>
                </div>
                <div>
                    <dt class="text-slate-500">Home Address</dt>
                    <dd class="font-medium whitespace-pre-line">{{ $student->address ?: '-' }}</dd>
                </div>
            </dl>

            <div class="mt-5 rounded-xl border border-slate-200 p-3 text-center">
                <p class="mb-2 text-sm font-medium text-slate-600">Personal QR</p>
                <img src="{{ $qrDataUri }}" alt="QR code for {{ $student->name }}" class="mx-auto w-44">
                <a href="{{ route('students.qr', $student) }}" class="mt-2 inline-block text-sm font-medium text-emerald-700 hover:underline">Download QR</a>
            </div>

            <div class="mt-5 flex flex-col gap-2">
                <a href="{{ route('students.edit', $student) }}" class="btn-secondary">Edit Personal Info</a>

                @can('super-admin')
                    <form method="POST" action="{{ route('students.destroy', $student) }}"
                          onsubmit="return confirm('Remove {{ addslashes($student->name) }}? This deletes their attendance and payment history and emails the student and super admin.')">
                        @csrf
                        @method('DELETE')
                        <button class="btn-danger w-full">Remove student</button>
                    </form>
                @endcan
            </div>
        </section>

        <section class="card lg:col-span-2">
            <h2 class="mb-4 text-lg font-semibold text-emerald-700">Attendance</h2>
            <x-attendance-calendar :months="$calendar" :student="$student" :editable="auth()->user()->isSuperAdmin()" />
        </section>
    </div>
</x-layouts.app>
