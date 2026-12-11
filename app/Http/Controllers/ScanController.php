<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Payment;
use App\Models\Student;
use App\Services\MembershipService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ScanController extends Controller
{
    public function index(): View
    {
        return view('scan.index');
    }

    /**
     * Called by the scanner page with the token read from a QR code.
     * Marks today's attendance and reports whether this month is paid.
     */
    public function store(Request $request, MembershipService $membership): JsonResponse
    {
        $data = $request->validate(['token' => ['required', 'string', 'max:255']]);

        $student = Student::firstWhere('qr_token', trim($data['token']));

        if (! $student) {
            return response()->json(['message' => 'This QR code does not belong to any registered student.'], 404);
        }

        $newlyMarked = $membership->markAttended($student, now(), $request->user(), Attendance::SOURCE_SCAN);

        return response()->json([
            'student' => [
                'id' => $student->id,
                'name' => $student->name,
                'url' => route('students.show', $student),
                'pay_url' => route('students.pay-now', $student),
            ],
            'already_marked' => ! $newlyMarked,
            'paid' => $student->hasPaidFor(Payment::currentMonth()),
            'month' => now()->format('F Y'),
        ]);
    }

    public function payNow(Request $request, Student $student, MembershipService $membership): JsonResponse
    {
        $payment = $membership->markPaid($student, now(), $request->user());

        return response()->json([
            'paid' => true,
            'paid_on' => $payment->paid_on->format('d M Y'),
            'message' => "{$student->name} is marked as paid for ".now()->format('F Y').'.',
        ]);
    }
}
