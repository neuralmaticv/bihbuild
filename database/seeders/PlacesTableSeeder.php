<?php

namespace Database\Seeders;

use App\Models\Place;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class PlacesTableSeeder extends Seeder
{
    public function run()
    {
        $jsonFilePath = storage_path('app/public/data/bh_places.json');
        $jsonContents = file_get_contents($jsonFilePath);
        $data = json_decode($jsonContents);

        foreach ($data->results as $placeData) {
            Place::create([
                'name' => $placeData->name,
                'latitude' => $placeData->location->latitude,
                'longitude' => $placeData->location->longitude,
            ]);
        }
    }
}

