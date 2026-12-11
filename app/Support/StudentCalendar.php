<?php

namespace App\Support;

use App\Models\Student;
use Carbon\CarbonImmutable;

/**
 * Builds the month grids shown on a student's profile.
 * A day is "paid" (red) if it is the paid date of a month, otherwise
 * "attended" (green) if the student attended, otherwise empty.
 */
class StudentCalendar
{
    public const PAID = 'paid';

    public const ATTENDED = 'attended';

    public static function firstVisibleDay(): CarbonImmutable
    {
        return CarbonImmutable::today()->startOfMonth()->subMonthsNoOverflow(max(1, config('sms.calendar_months')) - 1);
    }

    /**
     * @return list<array{label: string, month: string, leadingBlanks: int, paid: bool, days: list<array{date: string, day: int, state: ?string, attended: bool, isFuture: bool, isToday: bool}>}>
     */
    public static function for(Student $student): array
    {
        $start = static::firstVisibleDay();
        $today = CarbonImmutable::today();

        $attended = $student->attendances()
            ->where('date', '>=', $start->toDateString())
            ->pluck('date')
            ->map(fn ($date) => $date->toDateString())
            ->flip();

        $payments = $student->payments()
            ->where('paid_on', '>=', $start->toDateString())
            ->get(['month', 'paid_on']);

        $paidDates = $payments->map(fn ($payment) => $payment->paid_on->toDateString())->flip();
        $paidMonths = $payments->pluck('month')->flip();

        $months = [];

        for ($month = $today->startOfMonth(); $month->gte($start); $month = $month->subMonthNoOverflow()) {
            $days = [];

            for ($day = $month; $day->month === $month->month; $day = $day->addDay()) {
                $date = $day->toDateString();
                $isAttended = isset($attended[$date]);

                $days[] = [
                    'date' => $date,
                    'day' => $day->day,
                    'state' => isset($paidDates[$date]) ? self::PAID : ($isAttended ? self::ATTENDED : null),
                    'attended' => $isAttended,
                    'isFuture' => $day->gt($today),
                    'isToday' => $day->equalTo($today),
                ];
            }

            $months[] = [
                'label' => $month->format('F Y'),
                'month' => $month->format('Y-m'),
                'leadingBlanks' => $month->dayOfWeekIso - 1,
                'paid' => isset($paidMonths[$month->format('Y-m')]),
                'days' => $days,
            ];
        }

        return $months;
    }
}
