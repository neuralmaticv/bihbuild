<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
use App\Models\ProjectCategory;
use LaravelDaily\LaravelCharts\Classes\LaravelChart;

class PanelController extends Controller
{
    public function index() {  
        if ($user = auth()->user()->roles->contains('name', 'admin')) {
            $projects = Project::all();
        } else {
            $projects = auth()->user()->projects;
        }

        $chart_options = [
            'chart_title' => 'Korisnici po mjesecima',
            'report_type' => 'group_by_date',
            'model' => 'App\Models\User',
            'group_by_field' => 'created_at',
            'group_by_period' => 'month',
            'chart_type' => 'bar',
            'chart_color' => "255, 183, 3",
        ];
        $users_by_m = new LaravelChart($chart_options);

        $chart_options = [
            'chart_title' => 'Projekti po statusu',
            'report_type' => 'group_by_string',
            'model' => 'App\Models\Project',
            'group_by_field' => 'status',
            'chart_type' => 'pie',
        ];
        $projects_by_status = new LaravelChart($chart_options);

        $chart_options = [
            'chart_title' => 'Projekti po mjesecima',
            'report_type' => 'group_by_string',
            'model' => 'App\Models\Project',
            'group_by_field' => 'start_date',
            'group_by_period' => 'month',
            'aggregate_function' => 'count',
            'chart_type' => 'line',
            'chart_color' => "255, 183, 3",
            'continuous_time' => true,
        ];
        $projects_by_m = new LaravelChart($chart_options);

        $chart_options = [
            'chart_title' => 'Projekti po kategorijama [zadnjih 180 dana]',
            'chart_type' => 'bar',
            'report_type' => 'group_by_relationship',
            'model' => 'App\Models\Project',

            'relationship_name' => 'category', // represents function user() on Transaction model
            'group_by_field' => 'name', // users.name

            'aggregate_function' => 'count',
            'aggregate_field' => 'amount',
            
            'filter_field' => 'start_date',
            'filter_days' => 180,
            'chart_color' => '44, 62, 80',
        
        ];
        $projects_by_t = new LaravelChart($chart_options);



        return view('dashboard/panel', 
        [
            'categories' => ProjectCategory::with('projects')->get(),
            'projects' => $projects,
            'users_by_m' => $users_by_m,
            'projects_by_status' => $projects_by_status,
            'projects_by_m' => $projects_by_m,
            'projects_by_t' => $projects_by_t,
        ]);
    }

    public function create() {
        return view('dashboard/create', [
            'categories' => ProjectCategory::all()
        ]);
    }

    public function edit() {
        return view('dashboard/edit', [
            'categories' => ProjectCategory::all()
        ]);
    }
}
