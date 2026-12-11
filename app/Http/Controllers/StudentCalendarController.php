<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Student;
use App\Services\MembershipService;
use App\Support\StudentCalendar;
use Carbon\CarbonImmutable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Super admin edits made by clicking a date in a student's calendar.
 */
class StudentCalendarController extends Controller
{
    public function __construct(private MembershipService $membership) {}

    public function markAttended(Request $request, Student $student): RedirectResponse
    {
        $date = $this->validatedDate($request);

        $this->membership->markAttended($student, $date, $request->user());

        return back()->with('success', 'Attendance marked for '.$date->format('d M Y').'.');
    }

    public function markNotAttended(Request $request, Student $student): RedirectResponse
    {
        $date = $this->validatedDate($request);

        $this->membership->markNotAttended($student, $date);

        return back()->with('success', 'Attendance removed for '.$date->format('d M Y').'.');
    }

    public function markPaid(Request $request, Student $student): RedirectResponse
    {
        $date = $this->validatedDate($request);

        if ($student->hasPaidFor(Payment::monthOf($date))) {
            return back()->with('error', $date->format('F Y').' is already marked as paid.');
        }

        $this->membership->markPaid($student, $date, $request->user());

        return back()->with('success', $date->format('F Y').' marked as paid. Emails sent.');
    }

    public function markUnpaid(Request $request, Student $student): RedirectResponse
    {
        $date = $this->validatedDate($request);

        $this->membership->markUnpaid($student, Payment::monthOf($date), $request->user());

        return back()->with('success', $date->format('F Y').' marked as unpaid. Emails sent.');
    }

    private function validatedDate(Request $request): CarbonImmutable
    {
        $data = $request->validate([
            'date' => [
                'required',
                'date_format:Y-m-d',
                'after_or_equal:'.StudentCalendar::firstVisibleDay()->toDateString(),
                'before_or_equal:today',
            ],
        ]);

        return CarbonImmutable::createFromFormat('!Y-m-d', $data['date']);
    }
}
