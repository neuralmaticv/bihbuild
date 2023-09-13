<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\ProjectCategory;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;


class ProjectController extends Controller
{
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
