<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreAssessmentTypeRequest;
use App\Http\Requests\Admin\UpdateAssessmentTypeRequest;
use App\Models\AssessmentType;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class AssessmentTypeController extends Controller
{
    /**
     * Display all assessment types.
     */
    public function index(): Response
    {
        return Inertia::render('Admin/AssessmentTypes/Index', [
            'types' => AssessmentType::withCount('assessments')->orderBy('sort_order')->get(),
        ]);
    }

    /**
     * Show the form for creating a new type.
     */
    public function create(): Response
    {
        return Inertia::render('Admin/AssessmentTypes/Create');
    }

    /**
     * Store a newly created type.
     */
    public function store(StoreAssessmentTypeRequest $request): RedirectResponse
    {
        AssessmentType::create($request->validated());

        return redirect()->route('admin.assessment-types.index')->with('success', 'Novērtējuma veids ir pievienots.');
    }

    /**
     * Display the specified type.
     */
    public function show(AssessmentType $assessmentType): Response
    {
        return Inertia::render('Admin/AssessmentTypes/Show', [
            'type' => $assessmentType,
        ]);
    }

    /**
     * Show the form for editing the specified type.
     */
    public function edit(AssessmentType $assessmentType): Response
    {
        return Inertia::render('Admin/AssessmentTypes/Edit', [
            'type' => $assessmentType,
        ]);
    }

    /**
     * Update the specified type.
     */
    public function update(UpdateAssessmentTypeRequest $request, AssessmentType $assessmentType): RedirectResponse
    {
        $assessmentType->update($request->validated());

        return redirect()->route('admin.assessment-types.index')->with('success', 'Novērtējuma veids ir atjaunināts.');
    }

    /**
     * Remove the specified type.
     */
    public function destroy(AssessmentType $assessmentType): RedirectResponse
    {
        if ($assessmentType->assessments()->exists()) {
            return redirect()->back()->withErrors(['type' => 'Veidu nevar dzēst, jo tas tiek izmantots.']);
        }

        $assessmentType->delete();

        return redirect()->route('admin.assessment-types.index')->with('success', 'Novērtējuma veids ir dzēsts.');
    }
}
