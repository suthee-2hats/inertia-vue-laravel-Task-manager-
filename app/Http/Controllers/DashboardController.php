<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');

        $tasks = $request->user()
            ->tasks()
            ->when($search, fn ($query, $searchTerm) => $query->where('title', 'like', "%{$searchTerm}%"))
            ->latest()
            ->get();

        return Inertia::render('Dashboard', [
            'tasks' => $tasks,
            'filters' => [
                'search' => $search,
            ],
        ]);
    }
}
