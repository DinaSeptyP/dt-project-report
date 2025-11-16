<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    // LIST PROJECTS
    public function index(Request $request)
    {

        $projectsQuery = Project::query();

        if (!auth()->user()->isAdmin()) {
            // User biasa hanya lihat project dari divisinya
            $projectsQuery->where('department', auth()->user()->department);
        }

        $projects = $projectsQuery->get();

        $department = $request->department;

        // Ambil daftar departemen unik
        $departments = Project::select('department')->distinct()->pluck('department');

        // Ambil project + count notif unread
        $projects = Project::withCount([
            'notifications' => fn($q) =>
            $q->where('user_id', auth()->id())->where('is_read', false)
        ])
            ->when($department, fn($q) => $q->where('department', $department))
            ->orderBy('last_update', 'desc')
            ->get();

        return view('projects.index', compact('projects', 'departments', 'department'));
    }

    // CREATE PAGE
    public function create()
    {
        return view('projects.create');
    }

    // STORE PROJECT
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'department' => 'required',
            'status' => 'required|in:in_progress,released',
        ]);

        Project::create([
            'name' => $request->name,
            'department' => $request->department,
            'status' => $request->status,
            'last_update' => now(),
            'created_by' => auth()->id(),
        ]);

        return redirect()->route('projects.index')->with('success', 'Project created.');
    }

    // EDIT PAGE
    public function edit(Project $project)
    {
        return view('projects.edit', compact('project'));
    }

    // UPDATE PROJECT
    public function update(Request $request, Project $project)
    {
        if ($project->created_by !== auth()->id() && !auth()->user()->is_admin) {
            abort(403);
        }

        if ($request->has('status') && !$request->has('name') && !$request->has('department')) {
            $request->validate(['status' => 'required|in:in_progress,released']);
            $project->update([
                'status' => $request->status,
                'last_update' => now(),
            ]);
            return back()->with('success', 'Status updated.');
        }

        $request->validate([
            'name' => 'required',
            'department' => 'required',
            'status' => 'required|in:in_progress,released',
        ]);

        $project->update([
            'name' => $request->name,
            'department' => $request->department,
            'status' => $request->status,
            'last_update' => now(),
        ]);

        return redirect()->route('projects.index')->with('success', 'Project updated.');
    }

    // DELETE PROJECT
    public function destroy(Project $project)
    {
        if ($project->created_by !== auth()->id() && !auth()->user()->is_admin) {
            abort(403);
        }

        $project->delete();
        return redirect()->route('projects.index')->with('success', 'Project deleted.');
    }

    // SHOW PROJECT + COMMENTS
    public function show(Project $project)
    {
        $comments = $project->comments()->with('user')->get();
        return view('projects.show', compact('project', 'comments'));
    }

    // REPORT PAGE
    public function report(Request $request)
    {
        $departments = Project::select('department')->distinct()->pluck('department');
        $departmentFilter = $request->get('department');

        $projectsQuery = Project::query();
        if ($departmentFilter) {
            $projectsQuery->where('department', $departmentFilter);
        }
        $projects = $projectsQuery->get();

        // Data grafik 1: jumlah project per departemen
        $chart1Labels = $departments;
        $chart1Data = [];
        foreach ($departments as $dept) {
            $chart1Data[] = Project::where('department', $dept)->count();
        }

        // Data chart2: progress stacked bar per departemen
        $statuses = ['in_progress', 'released'];
        $chart2Data = [
            'in_progress' => [],
            'released' => []
        ];

        foreach ($departments as $dept) {
            foreach ($statuses as $status) {
                $chart2Data[$status][] = Project::where('department', $dept)->where('status', $status)->count();
            }
        }

        $chart2LabelsJs = $departments; // departemen sebagai label x-axis

        return view('projects.report', compact(
            'projects',
            'departments',
            'departmentFilter',
            'chart1Labels',
            'chart1Data',
            'chart2LabelsJs',
            'chart2Data'
        ));
    }
}
