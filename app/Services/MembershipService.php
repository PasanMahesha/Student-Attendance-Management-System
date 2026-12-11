<?php

namespace App\Services;

use App\Models\Attendance;
use App\Models\Payment;
use App\Models\Student;
use App\Models\User;
use Carbon\CarbonInterface;
use Illuminate\Database\UniqueConstraintViolationException;

/**
 * Business rules for attendance and monthly payments.
 */
class MembershipService
{
    public function __construct(private Notifier $notifier) {}

    /**
     * Returns true when a new attendance record was created,
     * false when the student was already marked for that date.
     */
    public function markAttended(Student $student, CarbonInterface $date, User $by, string $source = Attendance::SOURCE_MANUAL): bool
    {
        if ($student->attendances()->whereDate('date', $date->toDateString())->exists()) {
            return false;
        }

        try {
            Attendance::create([
                'student_id' => $student->id,
                'date' => $date->toDateString(),
                'source' => $source,
                'marked_by' => $by->id,
            ]);
        } catch (UniqueConstraintViolationException) {
            return false;
        }

        return true;
    }

    public function markNotAttended(Student $student, CarbonInterface $date): void
    {
        $student->attendances()->whereDate('date', $date->toDateString())->delete();
    }

    /**
     * Marks the month of $date as paid. Does nothing (and sends no email)
     * if that month is already paid, so a double click on "Pay Now" is harmless.
     */
    public function markPaid(Student $student, CarbonInterface $date, User $by): Payment
    {
        $payment = Payment::firstOrCreate(
            ['student_id' => $student->id, 'month' => Payment::monthOf($date)],
            ['paid_on' => $date->toDateString(), 'marked_by' => $by->id],
        );

        if ($payment->wasRecentlyCreated) {
            $this->notifier->paymentMarked($student, $payment, $by);
        }

        return $payment;
    }

    public function markUnpaid(Student $student, string $month, User $by): void
    {
        $deleted = $student->payments()->where('month', $month)->delete();

        if ($deleted) {
            $this->notifier->paymentRemoved($student, $month, $by);
        }
    }
}
