<?php

namespace App\Http\Controllers;

use App\Http\Requests\StudentRequest;
use App\Models\Batch;
use App\Models\Student;
use App\Services\Notifier;
use App\Services\QrCodeService;
use App\Support\StudentCalendar;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Str;
use Illuminate\View\View;

class StudentController extends Controller
{
    public const SORTS = [
        'name' => 'Name (A-Z)',
        'paid' => 'Paid first',
        'unpaid' => 'Unpaid first',
    ];

    public function index(Request $request): View
    {
        $sort = array_key_exists($request->query('sort'), self::SORTS) ? $request->query('sort') : 'name';
        $search = trim((string) $request->query('q'));
        $batch = $request->filled('batch') ? Batch::findOrFail($request->query('batch')) : null;

        $students = Student::query()
            ->with('batch')
            ->withPaidStatus()
            ->when($batch, fn ($q) => $q->where('batch_id', $batch->id))
            ->when($search !== '', fn ($q) => $q->where(fn ($q) => $q
                ->where('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")
                ->orWhere('contact_no', 'like', "%{$search}%")))
            ->when($sort === 'paid', fn ($q) => $q->orderByDesc('is_paid'))
            ->when($sort === 'unpaid', fn ($q) => $q->orderBy('is_paid'))
            ->orderBy('name')
            ->paginate(25)
            ->withQueryString();

        return view('students.index', [
            'students' => $students,
            'batch' => $batch,
            'sort' => $sort,
            'search' => $search,
            'sorts' => self::SORTS,
        ]);
    }

    public function create(Request $request): View
    {
        return view('students.create', [
            'student' => new Student(['batch_id' => $request->integer('batch') ?: null]),
            'batches' => Batch::orderBy('name')->get(),
        ]);
    }

    public function store(StudentRequest $request, Notifier $notifier): RedirectResponse
    {
        $student = new Student($request->validated());
        $student->created_by = $request->user()->id;
        $student->save();

        $notifier->studentRegistered($student);

        return redirect()->route('students.show', $student)
            ->with('success', "{$student->name} registered. The QR code was emailed to the student and super admin.");
    }

    public function show(Student $student, QrCodeService $qr): View
    {
        return view('students.show', [
            'student' => $student,
            'isPaid' => $student->isPaid(),
            'calendar' => StudentCalendar::for($student),
            'qrDataUri' => $qr->dataUri($student->qr_token, 300),
        ]);
    }

    public function edit(Student $student): View
    {
        return view('students.edit', [
            'student' => $student,
            'batches' => Batch::orderBy('name')->get(),
        ]);
    }

    public function update(StudentRequest $request, Student $student): RedirectResponse
    {
        $student->update($request->validated());

        return redirect()->route('students.show', $student)->with('success', 'Personal information updated.');
    }

    public function destroy(Request $request, Student $student, Notifier $notifier): RedirectResponse
    {
        $name = $student->name;
        $email = $student->email;
        $batchId = $student->batch_id;

        $student->delete();

        $notifier->studentRemoved($name, $email, $request->user());

        return redirect()->route('students.index', ['batch' => $batchId])->with('success', "{$name} was removed.");
    }

    public function qr(Student $student, QrCodeService $qr): Response
    {
        $filename = Str::slug($student->name).'-qr-code.png';

        return response($qr->png($student->qr_token), 200, [
            'Content-Type' => 'image/png',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }
}
