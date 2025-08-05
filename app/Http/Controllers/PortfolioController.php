<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Skill;
use App\Models\Project;

class PortfolioController extends Controller
{
public function index()
    {
        $skills = Skill::orderBy('name')->get();
        $projects = Project::orderBy('created_at', 'desc')->get();
        return view('home', compact('skills', 'projects'));
    }
    public function dashboard()
    {
        $skills = Skill::orderBy('name')->get();
        $projects = Project::orderBy('created_at', 'desc')->get();
        return view('dashboard', compact('skills', 'projects'));
    }

    
}
