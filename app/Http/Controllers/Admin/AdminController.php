<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Assessment;
use App\Models\CalendarEvent;
use App\Models\Course;
use App\Models\User;
use Inertia\Inertia;
use Inertia\Response;

class AdminController extends Controller
{
    /**
     * Display the administrator overview.
     */
    public function dashboard(): Response
    {
        return Inertia::render('Admin/Dashboard', [
            'counts' => [
                'users' => User::count(),
                'courses' => Course::count(),
                'assessments' => Assessment::count(),
                'events' => CalendarEvent::count(),
            ],
            'users' => User::with('role')
                ->withCount(['courses', 'assessments'])
                ->orderBy('name')
                ->take(10)
                ->get(),
        ]);
    }
}
