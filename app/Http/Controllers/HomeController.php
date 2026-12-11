<?php

namespace App\Http\Controllers;

use App\Models\Batch;
use App\Models\Payment;
use App\Models\Student;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $paidThisMonth = fn (Builder $q) => $q->whereHas('payments', fn (Builder $p) => $p->where('month', Payment::currentMonth()));

        $batches = Batch::query()
            ->withCount(['students', 'students as paid_count' => $paidThisMonth])
            ->orderBy('name')
            ->get();

        return view('home', [
            'batches' => $batches,
            'totalStudents' => Student::count(),
            'totalPaid' => $paidThisMonth(Student::query())->count(),
        ]);
    }
}
