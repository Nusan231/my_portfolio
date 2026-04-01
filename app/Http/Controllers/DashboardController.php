<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $projectCount = Project::count();
        $user = auth()->user();
        return view('admin.dashboard', compact('projectCount', 'user'));
    }
}
