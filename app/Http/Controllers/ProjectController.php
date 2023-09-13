<?php

namespace App\Http\Controllers;

use App\Models\Place;
use App\Models\Project;
use Illuminate\Http\Request;
use App\Models\ProjectCategory;
use Illuminate\Validation\Rule;


class ProjectController extends Controller
{
    public function create() {
        return view('dashboard/create', [
            'categories' => ProjectCategory::all()
        ]);
    }

    public function edit(Project $project) {
        //dd($project);

        return view('dashboard/edit', [
            'project' => $project,
            'categories' => ProjectCategory::all()
        ]);
    }

    public function getProjectsByCategory(Request $request) {
        $categoryId = $request->query('category_id');
        $projects = Project::where('project_category_id', $categoryId)->get();
        return response()->json($projects);
    }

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

        $data['user_id'] = auth()->user()->id;
        $project = Project::create($data);

        return redirect("/map")->with('message', 'Uspješno ste dodali projekat!');
    }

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

        // static method update() on the model
        $project->update($data);

        return redirect("/panel")->with('message', 'Uspješno ste ažurirali projekat!');
    }

    public function destroy(Project $project) {
         if (auth()->user()->roles->contains('name', 'admin') || auth()->user()->id == $project->user_id) {
            $project->delete();

            return redirect("/panel")->with('message', 'Uspješno ste obrisali projekat!');
        } else {
            abort(403, 'Nedozvoljen pristup!');
        }
    }

    public function findNearestPlace(Request $request)
    {
        function calculateDistance($lat1, $lon1, $lat2, $lon2) {
            $earthRadius = 6371; // radius of the earth in km

            $lat1 = deg2rad($lat1);
            $lon1 = deg2rad($lon1);
            $lat2 = deg2rad($lat2);
            $lon2 = deg2rad($lon2);

            $latDifference = $lat2 - $lat1;
            $lonDifference = $lon2 - $lon1;

            $a = sin($latDifference / 2) * sin($latDifference / 2) + cos($lat1) * cos($lat2) * sin($lonDifference / 2) * sin($lonDifference / 2);
            $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

            $distance = $earthRadius * $c; // distance in kilometers

            return $distance;
        }

        $userLat = $request->input('lat');
        $userLng = $request->input('lng');

        $places = Place::all(); // fetch all places from the database

        $closestPlace = null;
        $closestDistance = 10; // maximum distance in km

        foreach ($places as $place) {
            $distance = calculateDistance($userLat, $userLng, $place->latitude, $place->longitude);

            if ($distance < $closestDistance) {
                $closestDistance = $distance;
                $closestPlace = $place;
            }
        }

        if ($closestPlace) {
            return $closestPlace->name;
        } else {
            return "Nemamo podatke za mjesto u bazi!";
        }
    }
}
