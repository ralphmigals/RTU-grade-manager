<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\AssessmentTypeController;
use App\Http\Controllers\Admin\SemesterController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AssessmentController;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\StatisticsController;
use App\Http\Controllers\StudyPlanController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::inertia('/', 'Welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('courses', CourseController::class);
    Route::resource('assessments', AssessmentController::class);
    Route::resource('tasks', TaskController::class);
    Route::resource('study-plans', StudyPlanController::class)
        ->parameters(['study-plans' => 'studyPlan']);

    Route::get('calendar', [CalendarController::class, 'index'])->name('calendar.index');
    Route::post('calendar/import', [CalendarController::class, 'import'])
        ->middleware('throttle:10,1')
        ->name('calendar.import');
    Route::delete('calendar/events/{calendarEvent}', [CalendarController::class, 'destroyEvent'])
        ->name('calendar.events.destroy');

    Route::get('statistics', [StatisticsController::class, 'index'])->name('statistics.index');

    Route::middleware('role:admin')
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {
            Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
            Route::get('users', [UserController::class, 'index'])->name('users.index');
            Route::resource('assessment-types', AssessmentTypeController::class)
                ->parameters(['assessment-types' => 'assessmentType']);
            Route::resource('semesters', SemesterController::class);
        });
});

require __DIR__.'/settings.php';
