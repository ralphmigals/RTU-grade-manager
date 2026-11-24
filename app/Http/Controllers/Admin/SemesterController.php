<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreSemesterRequest;
use App\Http\Requests\Admin\UpdateSemesterRequest;
use App\Models\Semester;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class SemesterController extends Controller
{
    /**
     * Display all semesters.
     */
    public function index(): Response
    {
        return Inertia::render('Admin/Semesters/Index', [
            'semesters' => Semester::withCount('courses')->orderByDesc('starts_on')->get(),
        ]);
    }

    /**
     * Show the form for creating a new semester.
     */
    public function create(): Response
    {
        return Inertia::render('Admin/Semesters/Create');
    }

    /**
     * Store a newly created semester.
     */
    public function store(StoreSemesterRequest $request): RedirectResponse
    {
        Semester::create($request->validated());

        return redirect()->route('admin.semesters.index')->with('success', 'Semestris ir pievienots.');
    }

    /**
     * Display the specified semester.
     */
    public function show(Semester $semester): Response
    {
        return Inertia::render('Admin/Semesters/Show', [
            'semester' => $semester,
        ]);
    }

    /**
     * Show the form for editing the specified semester.
     */
    public function edit(Semester $semester): Response
    {
        return Inertia::render('Admin/Semesters/Edit', [
            'semester' => $semester,
        ]);
    }

    /**
     * Update the specified semester.
     */
    public function update(UpdateSemesterRequest $request, Semester $semester): RedirectResponse
    {
        $semester->update($request->validated());

        return redirect()->route('admin.semesters.index')->with('success', 'Semestris ir atjaunināts.');
    }

    /**
     * Remove the specified semester.
     */
    public function destroy(Semester $semester): RedirectResponse
    {
        if ($semester->courses()->exists()) {
            return redirect()->back()->withErrors(['semester' => 'Semestri nevar dzēst, jo tas tiek izmantots.']);
        }

        $semester->delete();

        return redirect()->route('admin.semesters.index')->with('success', 'Semestris ir dzēsts.');
    }
}
