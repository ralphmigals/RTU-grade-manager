<?php

namespace App\Http\Controllers;

use App\Models\Assessment;
use App\Models\CalendarEvent;
use App\Models\Course;
use App\Models\Task;
use App\Services\GradeStatistics;
use App\TaskStatus;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    /**
     * Display the student's overview.
     */
    public function index(Request $request, GradeStatistics $statistics): Response
    {
        $userId = $request->user()->id;

        $assessments = Assessment::where('user_id', $userId)
            ->with(['course', 'assessmentType'])
            ->get();

        return Inertia::render('Dashboard', [
            'summary' => $statistics->summarize($assessments),
            'courseCount' => Course::where('user_id', $userId)->count(),
            'recentAssessments' => $assessments->sortByDesc('created_at')->take(5)->values(),
            'upcomingTasks' => Task::where('user_id', $userId)
                ->where('status', '!=', TaskStatus::Done->value)
                ->where('due_at', '>=', now())
                ->with('course')
                ->orderBy('due_at')
                ->take(5)
                ->get(),
            'upcomingEvents' => CalendarEvent::where('user_id', $userId)
                ->where('starts_at', '>=', now())
                ->with('course')
                ->orderBy('starts_at')
                ->take(5)
                ->get(),
        ]);
    }
}
