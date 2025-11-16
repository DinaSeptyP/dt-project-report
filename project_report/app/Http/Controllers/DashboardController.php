<?php

namespace App\Http\Controllers;

use App\Models\Project;


class DashboardController extends Controller
{
    public function index()
    {
        $totalProjects = Project::count();
        return view('dashboard', compact('totalProjects'));
    }
}
