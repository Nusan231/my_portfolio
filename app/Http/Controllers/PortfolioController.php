<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Project;

class PortfolioController extends Controller
{
    public function index()
    {
        $profile = User::where('role', 'admin')->first();
        $projects = Project::orderBy('date', 'desc')->get();
        return view('welcome', compact('profile', 'projects'));
    }

    public function show(Project $project)
    {
        return view('projects.show', compact('project'));
    }
}
