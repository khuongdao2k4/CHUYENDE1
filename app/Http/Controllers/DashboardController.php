<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Employee;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalEmp = Employee::count();
        $totalDep = Department::count();
        $newEmp = Employee::query()
            ->with('department')
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact('totalEmp', 'totalDep', 'newEmp'));
    }
}
