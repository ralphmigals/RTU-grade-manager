<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAssessmentRequest;
use App\Http\Requests\UpdateAssessmentRequest;
use App\Models\Assessment;
use App\Models\AssessmentType;
use App\Models\Course;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class AssessmentController extends Controller
{
    /**
     * Display a listing of assessments with optional filters.
     */
    public function index(Request $request): Response
    {
        $userId = $request->user()->id;
        $status = $request->string('status')->toString();

        $assessments = Assessment::where('user_id', $userId)
            ->with(['course', 'assessmentType'])
            ->when($request->input('course'), fn ($query, string $courseId): mixed => $query->where('course_id', $courseId))
            ->when($request->input('type'), fn ($query, string $typeId): mixed => $query->where('assessment_type_id', $typeId))
            ->when($request->input('search'), fn ($query, string $search): mixed => $query->where('title', 'like', '%'.$search.'%'))
            ->when($status === 'pending', fn ($query): mixed => $query->whereNull('score')->whereNull('passed'))
            ->when($status === 'completed', function ($query): void {
                $query->where(fn ($nested): mixed => $nested->whereNotNull('score')->orWhereNotNull('passed'));
            })
            ->orderByDesc('due_at')
            ->paginate(15)
            ->withQueryString();

        return Inertia::render('Grades/Index', [
            'assessments' => $assessments,
            'courses' => Course::where('user_id', $userId)->orderBy('code')->get(['id', 'code', 'name']),
            'types' => AssessmentType::orderBy('sort_order')->get(['id', 'name', 'slug', 'grading_mode']),
            'filters' => $request->only(['course', 'type', 'status', 'search']),
        ]);
    }

    /**
     * Show the form for creating a new assessment.
     */
    public function create(): Response
    {
        $userId = auth()->id();

        return Inertia::render('Grades/Create', [
            'courses' => Course::where('user_id', $userId)->orderBy('code')->get(['id', 'code', 'name']),
            'types' => AssessmentType::orderBy('sort_order')->get(['id', 'name', 'slug', 'grading_mode']),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreAssessmentRequest $request): RedirectResponse
    {
        Assessment::create([
            ...$request->validated(),
            'user_id' => $request->user()->id,
        ]);

        return redirect()->route('assessments.index')->with('success', 'Atzīme ir pievienota.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Assessment $assessment): Response
    {
        $this->authorize('view', $assessment);

        return Inertia::render('Grades/Show', [
            'assessment' => $assessment->load(['course', 'assessmentType']),
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Assessment $assessment): Response
    {
        $this->authorize('update', $assessment);
        $userId = auth()->id();

        return Inertia::render('Grades/Edit', [
            'assessment' => $assessment,
            'courses' => Course::where('user_id', $userId)->orderBy('code')->get(['id', 'code', 'name']),
            'types' => AssessmentType::orderBy('sort_order')->get(['id', 'name', 'slug', 'grading_mode']),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateAssessmentRequest $request, Assessment $assessment): RedirectResponse
    {
        $this->authorize('update', $assessment);

        $assessment->update($request->validated());

        return redirect()->route('assessments.index')->with('success', 'Atzīme ir atjaunināta.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Assessment $assessment): RedirectResponse
    {
        $this->authorize('delete', $assessment);

        $assessment->delete();

        return redirect()->route('assessments.index')->with('success', 'Atzīme ir dzēsta.');
    }
}
