<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreStudyPlanRequest;
use App\Http\Requests\UpdateStudyPlanRequest;
use App\Models\Course;
use App\Models\Semester;
use App\Models\StudyPlan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class StudyPlanController extends Controller
{
    /**
     * Display a listing of study plans.
     */
    public function index(Request $request): Response
    {
        return Inertia::render('StudyPlans/Index', [
            'plans' => StudyPlan::where('user_id', $request->user()->id)
                ->with(['semester', 'courses'])
                ->get(),
        ]);
    }

    /**
     * Show the form for creating a new study plan.
     */
    public function create(): Response
    {
        $userId = auth()->id();

        return Inertia::render('StudyPlans/Create', [
            'semesters' => Semester::orderByDesc('starts_on')->get(),
            'courses' => Course::where('user_id', $userId)->orderBy('code')->get(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreStudyPlanRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $plan = StudyPlan::create([
            'user_id' => $request->user()->id,
            'name' => $validated['name'],
            'semester_id' => $validated['semester_id'] ?? null,
        ]);

        $this->syncCourses($request, $plan);

        return redirect()->route('study-plans.index')->with('success', 'Mācību plāns ir izveidots.');
    }

    /**
     * Display the specified resource.
     */
    public function show(StudyPlan $studyPlan): Response
    {
        $this->authorize('view', $studyPlan);

        return Inertia::render('StudyPlans/Show', [
            'plan' => $studyPlan->load(['semester', 'courses']),
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(StudyPlan $studyPlan): Response
    {
        $this->authorize('update', $studyPlan);
        $userId = auth()->id();

        return Inertia::render('StudyPlans/Edit', [
            'plan' => $studyPlan->load('courses'),
            'semesters' => Semester::orderByDesc('starts_on')->get(),
            'courses' => Course::where('user_id', $userId)->orderBy('code')->get(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateStudyPlanRequest $request, StudyPlan $studyPlan): RedirectResponse
    {
        $this->authorize('update', $studyPlan);

        $validated = $request->validated();
        $studyPlan->update([
            'name' => $validated['name'],
            'semester_id' => $validated['semester_id'] ?? null,
        ]);

        $this->syncCourses($request, $studyPlan);

        return redirect()->route('study-plans.index')->with('success', 'Mācību plāns ir atjaunināts.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(StudyPlan $studyPlan): RedirectResponse
    {
        $this->authorize('delete', $studyPlan);

        $studyPlan->delete();

        return redirect()->route('study-plans.index')->with('success', 'Mācību plāns ir dzēsts.');
    }

    /**
     * Attach only courses owned by the current user to the plan.
     */
    private function syncCourses(Request $request, StudyPlan $studyPlan): void
    {
        /** @var array<int, array{course_id?: int|string|null, planned_credits?: int|string|null, status?: string|null}> $coursesInput */
        $coursesInput = $request->input('courses', []);
        $courses = collect($coursesInput)
            ->pluck('course_id')
            ->filter()
            ->all();

        $ownedCourseIds = Course::where('user_id', $request->user()->id)
            ->whereIn('id', $courses)
            ->pluck('id');

        $payload = collect($coursesInput)
            ->filter(fn (array $item): bool => isset($item['course_id']) && $ownedCourseIds->contains($item['course_id']))
            ->mapWithKeys(fn (array $item): array => [
                (int) $item['course_id'] => [
                    'planned_credits' => (int) ($item['planned_credits'] ?? 0),
                    'status' => $item['status'] ?? 'planned',
                ],
            ])
            ->all();

        $studyPlan->courses()->sync($payload);
    }
}
