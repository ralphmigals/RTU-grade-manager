<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class UserController extends Controller
{
    /**
     * Display all registered users.
     */
    public function index(Request $request): Response
    {
        return Inertia::render('Admin/Users/Index', [
            'users' => User::with('role')
                ->withCount(['courses', 'assessments', 'tasks'])
                ->when($request->input('search'), fn ($query, string $search): mixed => $query
                    ->where('name', 'like', '%'.$search.'%')
                    ->orWhere('email', 'like', '%'.$search.'%'))
                ->orderBy('name')
                ->paginate(20)
                ->withQueryString(),
            'filters' => $request->only(['search']),
        ]);
    }
}
