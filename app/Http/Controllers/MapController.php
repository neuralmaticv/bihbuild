<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class MapController extends Controller
{
    public function index() {
        $projects = Project::with('category')->get();
        
        return view('map/map',
            ['projects' => $projects]);
    }
}
