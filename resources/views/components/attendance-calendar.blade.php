@props(['months', 'student', 'editable' => false])

<div x-data="{ day: null }">
    <div class="mb-4 flex flex-wrap items-center gap-4 text-sm text-slate-600">
        <span class="flex items-center gap-2"><span class="h-4 w-4 rounded bg-emerald-500"></span> Attended</span>
        <span class="flex items-center gap-2"><span class="h-4 w-4 rounded bg-rose-500"></span> Paid date</span>
        @if ($editable)
            <span class="text-slate-400">Tap a date to change it</span>
        @endif
    </div>

    <div class="grid gap-6 sm:grid-cols-2">
        @foreach ($months as $month)
            <div>
                <div class="mb-2 flex items-center justify-between">
                    <h3 class="font-semibold">{{ $month['label'] }}</h3>
                    <span class="{{ $month['paid'] ? 'badge-paid' : 'badge-unpaid' }}">{{ $month['paid'] ? 'Paid' : 'Unpaid' }}</span>
                </div>

                <div class="grid grid-cols-7 gap-1 text-center text-xs">
                    @foreach (['M', 'T', 'W', 'T', 'F', 'S', 'S'] as $weekday)
                        <div class="py-1 font-medium text-slate-400">{{ $weekday }}</div>
                    @endforeach

                    @for ($i = 0; $i < $month['leadingBlanks']; $i++)
                        <div></div>
                    @endfor

                    @foreach ($month['days'] as $d)
                        @php
                            $classes = match ($d['state']) {
                                'paid' => 'bg-rose-500 text-white font-semibold',
                                'attended' => 'bg-emerald-500 text-white font-semibold',
                                default => $d['isFuture'] ? 'text-slate-300' : 'text-slate-700 bg-slate-50',
                            };
                            $classes .= $d['isToday'] ? ' ring-2 ring-offset-1 ring-slate-800' : '';
                        @endphp

                        @if ($editable && ! $d['isFuture'])
                            <button type="button"
                                    @click="day = @js([
                                        'date' => $d['date'],
                                        'label' => \Carbon\Carbon::parse($d['date'])->format('l, d F Y'),
                                        'monthLabel' => $month['label'],
                                        'attended' => $d['attended'],
                                        'isPaidDate' => $d['state'] === 'paid',
                                        'monthPaid' => $month['paid'],
                                    ])"
                                    class="aspect-square rounded-md text-sm hover:opacity-80 {{ $classes }}">
                                {{ $d['day'] }}
                            </button>
                        @else
                            <div class="flex aspect-square items-center justify-center rounded-md text-sm {{ $classes }}">{{ $d['day'] }}</div>
                        @endif
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>

    @if ($editable)
        <div x-cloak x-show="day" x-transition.opacity class="fixed inset-0 z-40 flex items-end justify-center bg-slate-900/50 p-4 sm:items-center" @keydown.escape.window="day = null">
            <div class="w-full max-w-sm rounded-2xl bg-white p-5 shadow-xl" @click.outside="day = null">
                <template x-if="day">
                    <div class="space-y-3">
                        <div>
                            <p class="text-sm text-slate-500">{{ $student->name }}</p>
                            <h3 class="text-lg font-semibold" x-text="day.label"></h3>
                        </div>

                        <form method="POST" :action="day.attended ? '{{ route('students.attendance.destroy', $student) }}' : '{{ route('students.attendance.store', $student) }}'">
                            @csrf
                            <input type="hidden" name="_method" :value="day.attended ? 'DELETE' : 'POST'">
                            <input type="hidden" name="date" :value="day.date">
                            <button class="w-full" :class="day.attended ? 'btn-secondary' : 'btn-primary'"
                                    x-text="day.attended ? 'Mark as not attended' : 'Mark as attended'"></button>
                        </form>

                        <template x-if="day.isPaidDate">
                            <form method="POST" action="{{ route('students.payments.destroy', $student) }}" onsubmit="return confirm('Mark this month as unpaid? An email will be sent to the student and super admin.')">
                                @csrf
                                @method('DELETE')
                                <input type="hidden" name="date" :value="day.date">
                                <button class="btn-danger w-full" x-text="'Mark ' + day.monthLabel + ' as unpaid'"></button>
                            </form>
                        </template>

                        <template x-if="!day.isPaidDate && !day.monthPaid">
                            <form method="POST" action="{{ route('students.payments.store', $student) }}" onsubmit="return confirm('Mark this month as paid on this date? An email will be sent to the student and super admin.')">
                                @csrf
                                <input type="hidden" name="date" :value="day.date">
                                <button class="btn-danger w-full">Mark as paid on this date</button>
                            </form>
                        </template>

                        <p x-show="!day.isPaidDate && day.monthPaid" class="rounded-lg bg-slate-50 p-3 text-sm text-slate-600">
                            <span x-text="day.monthLabel"></span> is already paid on another date. Tap the red date to mark it unpaid first.
                        </p>

                        <button type="button" @click="day = null" class="btn-secondary w-full">Cancel</button>
                    </div>
                </template>
            </div>
        </div>
    @endif
</div>
