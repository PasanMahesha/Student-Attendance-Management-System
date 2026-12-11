<?php

namespace App\Http\Controllers;

use App\Models\Batch;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BatchController extends Controller
{
    public function index(): View
    {
        return view('batches.index', [
            'batches' => Batch::withCount('students')->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:batches,name'],
        ], [
            'name.unique' => 'This batch already exists.',
        ]);

        $batch = Batch::create($data);

        return redirect()->route('batches.index')->with('success', "{$batch->name} added.");
    }

    public function destroy(Batch $batch): RedirectResponse
    {
        $count = $batch->students()->count();

        if ($count > 0) {
            return redirect()->route('batches.index')
                ->with('error', "{$batch->name} still has {$count} student(s). Move or remove them before removing the batch.");
        }

        $batch->delete();

        return redirect()->route('batches.index')->with('success', "{$batch->name} removed.");
    }
}
