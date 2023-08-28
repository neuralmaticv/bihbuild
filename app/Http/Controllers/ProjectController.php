<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\ProjectCategory;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use LaravelDaily\LaravelCharts\Classes\LaravelChart;


class ProjectController extends Controller
{
    // pocetna stranica panela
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

        return view('dashboard.panel', [
            'categories' => ProjectCategory::with('projects')->get(),
            'projects' => $projects,
            'users_by_m' => $users_by_m,
            'projects_by_status' => $projects_by_status,
            'projects_by_m' => $projects_by_m,
            'projects_by_t' => $projects_by_t,
        ]);
    }

    // stranica za kreiranje projekta
    public function create() {
        return view('dashboard/create', [
            'categories' => ProjectCategory::all()
        ]);
    }

    // stranica za editovanje projekta
    public function edit(Project $project) {
        //dd($project);

        return view('dashboard/edit', [
            'project' => $project,
            'categories' => ProjectCategory::all()
        ]);
    }

    // vrati projekte po kategoriji
    public function getProjectsByCategory(Request $request) {
        $categoryId = $request->query('category_id');
        $projects = Project::where('project_category_id', $categoryId)->get();
        return response()->json($projects);
    }

    // sacuvaj novi projekat
    public function store(Request $request) {
        //dd($request->all());

        $data = $request->validate([
            'name' => ['required', Rule::unique('projects', 'name')],
            'address' => ['required'],
            'latitude' => ['required'],
            'longitude' => ['required'],
            'description' => 'required',
            'status' => ['required', Rule::in(['u izgradnji', 'u planu', 'zavrsen', 'obustavljen'])],
            'project_category_id' => ['required', Rule::exists('project_categories', 'id')],
            'start_date' => ['required', 'date'],
            'end_date' => ['nullable', 'date', 'after:start_date'],
            'area' => ['nullable', 'numeric'],
            'floors' => ['nullable', 'integer'],
        ],
        [
            'name.required' => 'Ime projekta je obavezno!',
            'name.unique' => 'Projekat sa ovim imenom već postoji!',
            'address.required' => 'Adresa projekta je obavezna!',
            'latitude.required' => 'Latitude je obavezna!',
            'longitude.required' => 'Longitude je obavezan!',
            'description.required' => 'Opis projekta je obavezan!',
            'status.required' => 'Status projekta je obavezan!',
            'status.in' => 'Status projekta nije validan!',
            'project_category_id.required' => 'Kategorija projekta je obavezna!',
            'project_category_id.exists' => 'Kategorija projekta nije validna!',
            'start_date.required' => 'Datum poč projeetkakta je obavezan!',
            'start_date.date' => 'Datum početka projekta nije validan!',
            'end_date.date' => 'Datum završetka projekta nije validan!',
            'end_date.after' => 'Datum završetka projekta mora biti nakon datuma početka!',
            'area.numeric' => 'Površina projekta nije validna!',
            'floors.integer' => 'Broj spratova projekta nije validan!',
        ]);

        $project = Project::create($data);
        $project->users()->attach(auth()->user()->id);

        return redirect("/map")->with('success', 'Uspješno ste dodali projekat!');
    }

    // azuriraj projekat
    public function update(Request $request, Project $project) {
        // dd($request->all());
        
        $data = $request->validate([
            'name' => ['required', Rule::unique('projects', 'name')->ignore($project->id)],
            'address' => ['required'],
            'latitude' => ['required'],
            'longitude' => ['required'],
            'description' => 'required',
            'status' => ['required', Rule::in(['u izgradnji', 'u planu', 'zavrsen', 'obustavljen'])],
            'project_category_id' => ['required', Rule::exists('project_categories', 'id')],
            'start_date' => ['required', 'date'],
            'end_date' => ['nullable', 'date', 'after:start_date'],
            'area' => ['nullable', 'numeric'],
            'floors' => ['nullable', 'integer'],
        ],
        [
            'name.required' => 'Ime projekta je obavezno!',
            'name.unique' => 'Projekat sa ovim imenom već postoji!',
            'address.required' => 'Adresa projekta je obavezna!',
            'latitude.required' => 'Latitude je obavezna!',
            'longitude.required' => 'Longitude je obavezan!',
            'description.required' => 'Opis projekta je obavezan!',
            'status.required' => 'Status projekta je obavezan!',
            'status.in' => 'Status projekta nije validan!',
            'project_category_id.required' => 'Kategorija projekta je obavezna!',
            'project_category_id.exists' => 'Kategorija projekta nije validna!',
            'start_date.required' => 'Datum poč projeetkakta je obavezan!',
            'start_date.date' => 'Datum početka projekta nije validan!',
            'end_date.date' => 'Datum završetka projekta nije validan!',
            'end_date.after' => 'Datum završetka projekta mora biti nakon datuma početka!',
            'area.numeric' => 'Površina projekta nije validna!',
            'floors.integer' => 'Broj spratova projekta nije validan!',
        ]);

        // koristimo staticku metodu update za konkretan listing
        $project->update($data);

        return redirect("/panel")->with('message', 'Uspješno ste ažurirali projekat!');
    }

    public function destroy(Project $project) {
         if (auth()->user()->roles->contains('name', 'admin')) {
            $project->delete();

            return redirect("/panel")->with('message', 'Obrisan oglas.');
        } else {
            abort(403, 'Unauthorized action.');

        }
    }
}
