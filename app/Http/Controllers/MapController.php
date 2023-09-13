<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
use App\Models\ProjectCategory;

class MapController extends Controller
{
    public function index() {
        $projects = Project::with(['category', 'user'])->get();
        
        return view('map/map', [
            'projects' => $projects,
            'categories' => ProjectCategory::with('projects')->get(),
        ]);
    }
}
