<?php

namespace App\Http\Controllers;

use App\Models\Assessment;
use App\Models\Semester;
use App\Services\GradeStatistics;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class StatisticsController extends Controller
{
    /**
     * Display statistics calculated only from the student's own assessments.
     */
    public function index(Request $request, GradeStatistics $statistics): Response
    {
        $assessments = Assessment::where('user_id', $request->user()->id)
            ->with(['course', 'assessmentType'])
            ->when($request->input('semester'), function ($query, string $semesterId): void {
                $query->whereHas('course', fn ($courseQuery): mixed => $courseQuery->where('semester_id', $semesterId));
            })
            ->get();

        return Inertia::render('Statistics/Index', [
            'statistics' => $statistics->summarize($assessments),
            'assessments' => $assessments->sortByDesc('due_at')->take(12)->values(),
            'filters' => $request->only(['semester']),
            'semesters' => Semester::orderByDesc('starts_on')->get(['id', 'name']),
        ]);
    }
}
