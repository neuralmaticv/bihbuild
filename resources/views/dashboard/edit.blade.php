<x-app-layout>
    <div class="flex items-center justify-center">
        <div class="max-w-3xl w-full sm:px-6 lg:px-8 ">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <h2 class="text-2xl font-semibold text-gray-800 mt-5 text-center">Uredi informacije</h2>

                <form method="POST" action="/projects/{{ $project->id }}" class="p-6 space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="name" class="block font-medium text-gray-700">Naziv projekta*</label>
                        <input type="text" id="name" name="name" class="mt-1 p-2 border rounded-lg w-full"
                            required value="{{ $project->name }}">

                        @error('name')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="address" class="block font-medium text-gray-700">Adresa*</label>
                        <input type="text" id="address" name="address" class="mt-1 p-2 border rounded-lg w-full"
                            required value="{{ $project->address }}">

                        @error('address')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="map-form">
                        <div id="map-form"></div>
                    </div>
                    <div>
                        <label for="latitude" class="block font-medium text-gray-700">Geo. širina
                            (latitude)*</label>
                        <input type="number" step="any" id="latitude" name="latitude"
                            class="mt-1 p-2 border rounded-lg w-full" value="{{ $project->latitude }}" required>
                    </div>

                    <div>
                        <label for="longitude" class="block font-medium text-gray-700">Geo. dužina
                            (longitude)*</label>
                        <input type="number" step="any" id="longitude" name="longitude"
                            class="mt-1 p-2 border rounded-lg w-full" value="{{ $project->longitude }}" required>
                    </div>

                    <div>
                        <label for="description" class="block font-medium text-gray-700">Opis*</label>
                        <textarea id="description" name="description" rows="4" class="mt-1 p-2 border rounded-lg w-full" required>{{ $project->description }}</textarea>
                    </div>

                    <div>
                        <label for="status">Status projekta*</label>
                        <select name="status" id="status" vaa>
                            <option value="none" selected disabled hidden>Izaberite status</option>
                            <option value="u izgradnji" @if ($project->status == 'u izgradnji') selected @endif>U izgradnji
                            </option>
                            <option value="zavrsen" @if ($project->status == 'zavrsen') selected @endif>Završen</option>
                            <option value="u planu" @if ($project->status == 'u planu') selected @endif>U planu</option>
                            <option value="obustavljen" @if ($project->status == 'obustavljen') selected @endif>Obustavljen
                            </option>
                        </select>

                        @error('status')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="project_category_id">Kategorija projekta*</label>
                        <select name="project_category_id" id="category">
                            <option value="none" selected disabled hidden>Izaberite kategoriju</option>

                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @if ($category->id == $project->project_category_id) selected @endif>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>

                        @error('project_category_id')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="start_date" class="block font-medium text-gray-700">Početak radova*</label>
                        <input type="date" id="start_date" name="start_date"
                            class="mt-1 p-2 border rounded-lg w-full" required value="{{ $project->start_date }}">

                        @error('start_date')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="end_date" class="block font-medium text-gray-700">Kraj radova</label>
                        <input type="date" id="end_date" name="end_date" class="mt-1 p-2 border rounded-lg w-full"
                            value="{{ $project->end_date }}">

                        @error('end_date')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="area" class="block font-medium text-gray-700">Površina u m<sup>2</sup></label>
                        <input type="number" step="any" id="area" name="area"
                            class="mt-1 p-2 border rounded-lg w-full" value="{{ $project->area }}">

                        @error('area')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="floors" class="block font-medium text-gray-700">Broj spratova</label>
                        <input type="number" id="floors" name="floors" class="mt-1 p-2 border rounded-lg w-full"
                            value="{{ $project->floors }}">

                        @error('floors')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex flex-col items-center">
                        <button type="submit"
                            class="px-4 py-3 bg-green-600 text-white font-bold rounded-xl flex items-center hover:bg-green-700">
                            <i class='material-icons mr-2'>save</i>
                            Sačuvaj promjene</button>
                    </div>
                </form>

                <div class="flex justify-between p-6">
                    <button type="button"
                        class="px-4 py-2 bg-slate-300 text-black rounded-lg mt-2 flex items-center hover:bg-orange-500 hover:text-white"
                        onclick="window.location.href='/panel'">
                        <i class='material-icons mr-2'>arrow_back</i>
                        Odustani
                    </button>
                    @if (auth()->user()->roles->contains('name', 'admin') || auth()->user()->id === $project->user_id)
                        <form method="POST" action="/projects/{{ $project->id }}">
                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                class="px-4 py-2 bg-red-600 text-white font-bold rounded-lg mt-2 flex items-center hover:text-black">
                                <i class='material-icons mr-2'>delete_forever</i>
                                Obriši
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <script src='https://unpkg.com/leaflet@1.8.0/dist/leaflet.js' crossorigin=''></script>
    <script>
        let projectLat = document.getElementById('latitude').value;
        let projectLng = document.getElementById('longitude').value;
        let map;

        function initMap() {
            let southWest = L.latLng(44.683911, 17.07723);
            let northEast = L.latLng(44.867691, 17.393283);
            let bounds = L.latLngBounds(southWest, northEast);

            map = L.map("map-form", {
                center: {
                    lat: projectLat,
                    lng: projectLng
                },
                zoomControl: false,
                fullscreenControl: false,
                zoom: 12,
                maxZoom: 18,
                minZoom: 5,
            });

            let baselayers = {
                OpenStreetMap: L.tileLayer(
                    "https://tile.openstreetmap.org/{z}/{x}/{y}.png", {
                        maxZoom: 19,
                        attribution: '&copy; <a href="http://www.openstreetmap.org/copyright">OpenStreetMap</a>',
                    }
                ),
            };
            baselayers["OpenStreetMap"].addTo(map);

            L.control
                .zoom({
                    position: "bottomright",
                })
                .addTo(map);
        }

        initMap()
        let marker = L.marker([projectLat, projectLng]).addTo(map);


        function updateMarker(lat, lng) {
            marker.setLatLng([lat, lng])
                .bindPopup(`Lokacija:<br>Latitude: ${lat}<br>Longitude: ${lng}`)
                .openPopup();
            return false;
        }

        map.on("click", function(e) {
            let lat = e.latlng.lat.toString().substring(0, 9);
            let lng = e.latlng.lng.toString().substring(0, 9);

            $("#latitude").val(lat);
            $("#longitude").val(lng);

            // get place name from coordinates
            fetch(`/find-nearest-place?lat=${lat}&lng=${lng}`)
                .then((response) => {
                    if (response.ok) {
                        return response.text();
                    } else {
                        throw new Error("error");
                    }
                })
                .then((response) => {
                    $("#address").val(response);
                })

            updateMarker(lat, lng);
        });

        var updateMarkerByInputs = function() {
            return updateMarker($('#latitude').val(), $('#longitude').val());
        }
        $('#latitude').on('input', updateMarkerByInputs);
        $('#longitude').on('input', updateMarkerByInputs);
    </script>
</x-app-layout>
