<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $projects = Project::all();
        return view('projects.index', compact('projects'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('projects.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'icon' => 'required|string|max:255',
            'url' => 'nullable|url|max:500',
            'github_url' => 'nullable|url|max:500',
        ]);

        Project::create([
            'name' => $request->name,
            'description' => $request->description,
            'icon' => $request->icon,
            'url' => $request->url,
            'github_url' => $request->github_url,
        ]);

        return redirect()->route('dashboard')
            ->with('success', 'Projeto criado com sucesso!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Project $project)
    {
        return view('projects.show', compact('project'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Project $project)
    {
        return view('projects.edit', compact('project'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Project $project)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'icon' => 'required|string|max:255',
            'url' => 'nullable|url|max:500',
            'github_url' => 'nullable|url|max:500',
        ]);

        $project->update([
            'name' => $request->name,
            'description' => $request->description,
            'icon' => $request->icon,
            'url' => $request->url,
            'github_url' => $request->github_url,
        ]);

        return redirect()->route('dashboard')
            ->with('success', 'Projeto atualizado com sucesso!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Project $project)
    {
        $project->delete();

        return redirect()->route('dashboard')
            ->with('success', 'Projeto excluído com sucesso!');
    }
}