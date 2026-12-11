<?php

namespace App\Services;

use App\Mail\AdminPasswordReset;
use App\Mail\AdminRemoved;
use App\Mail\PaymentStatusChanged;
use App\Mail\StudentRegistered;
use App\Mail\StudentRemoved;
use App\Models\Payment;
use App\Models\Student;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Contracts\Mail\Mailable;
use Illuminate\Support\Facades\Mail;

/**
 * Sends every system email. Each one goes to the affected person,
 * with all super admins in CC.
 */
class Notifier
{
    public function studentRegistered(Student $student): void
    {
        $this->send($student->email, new StudentRegistered($student));
    }

    public function paymentMarked(Student $student, Payment $payment, User $by): void
    {
        $this->send($student->email, new PaymentStatusChanged(
            studentName: $student->name,
            monthLabel: $this->monthLabel($payment->month),
            paid: true,
            paidOn: $payment->paid_on->format('d M Y'),
            changedBy: $by->name,
        ));
    }

    public function paymentRemoved(Student $student, string $month, User $by): void
    {
        $this->send($student->email, new PaymentStatusChanged(
            studentName: $student->name,
            monthLabel: $this->monthLabel($month),
            paid: false,
            paidOn: null,
            changedBy: $by->name,
        ));
    }

    public function studentRemoved(string $name, string $email, User $by): void
    {
        $this->send($email, new StudentRemoved($name, $by->name));
    }

    public function adminRemoved(string $name, string $email, User $by): void
    {
        $this->send($email, new AdminRemoved($name, $by->name));
    }

    public function adminPasswordReset(User $admin, string $password, User $by): void
    {
        $this->send($admin->email, new AdminPasswordReset($admin->name, $admin->email, $password, $by->name));
    }

    private function send(string $to, Mailable $mail): void
    {
        $cc = array_values(array_diff(User::superAdminEmails(), [$to]));

        Mail::to($to)->cc($cc)->send($mail);
    }

    private function monthLabel(string $month): string
    {
        return Carbon::createFromFormat('Y-m-d', $month.'-01')->format('F Y');
    }
}
