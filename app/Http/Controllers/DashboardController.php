<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');

        $tasks = Task::query()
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
