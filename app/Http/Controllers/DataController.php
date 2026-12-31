<?php

namespace App\Http\Controllers;

use App\Exports\ArrayExport;
use App\Models\ImportBatch;
use App\Services\LearnerExportService;
use App\Services\LearnerImportService;
use App\Support\SchoolContext;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class DataController extends Controller
{
    public function index()
    {
        $batches = ImportBatch::query()->latest('id')->limit(10)->get();
        $latest = ImportBatch::query()->latest('id')->first();
        $learnerCount = \App\Models\Student::query()->count();

        return view('data.index', compact('batches', 'latest', 'learnerCount'));
    }

    public function import(Request $request, LearnerImportService $importer)
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:xlsx,xls,csv', 'max:10240'],
        ]);

        $batch = $importer->import($request->file('file'), app(SchoolContext::class)->id());

        if ($batch->status === 'failed') {
            return back()->with('error', 'Import failed: ' . ($batch->errors[0]['error'] ?? 'Unknown error'));
        }

        return back()->with(
            'success',
            "Import complete: {$batch->created_count} created, {$batch->updated_count} updated, "
            . "{$batch->linked_count} guardian links, {$batch->skipped_count} skipped."
        );
    }

    public function export(LearnerExportService $export)
    {
        $schoolId = app(SchoolContext::class)->id();
        $rows = $export->rows($schoolId);

        return Excel::download(
            new ArrayExport($export->headings(), $rows),
            'kemis_learner_register_' . now()->format('Ymd_His') . '.xlsx'
        );
    }

    public function template(LearnerExportService $export)
    {
        return Excel::download(
            new ArrayExport($export->templateHeadings(), $export->templateRows()),
            'benedicta_learner_import_template.xlsx'
        );
    }
}
