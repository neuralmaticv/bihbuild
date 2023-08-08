<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class MapController extends Controller
{
    public function index() {
        
        return view('map/map',
            ['projects' => Project::all()]);
    }
}
