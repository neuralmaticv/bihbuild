<x-app-layout>
    <div class="max-w-xl mx-left py-6 sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
            <h2 class="text-2xl font-semibold text-gray-800 mb-4">Dodajte novo gradilište</h2>

            <form action="" method="POST" class="p-6 space-y-4">
                @csrf

                <div>
                    <label for="name" class="block font-medium text-gray-700">Naziv projekta</label>
                    <input type="text" id="name" name="name" class="mt-1 p-2 border rounded-lg w-full"
                        required>
                </div>

                <div>
                    <label for="address" class="block font-medium text-gray-700">Adresa</label>
                    <input type="text" id="address" name="address" class="mt-1 p-2 border rounded-lg w-full"
                        required>
                </div>
                <div class="map-form">
                    <div id="map-form"></div>
                </div>
                <div>
                    <label for="latitude" class="block font-medium text-gray-700">Latitude</label>
                    <input type="number" step="any" id="latitude" name="latitude"
                        class="mt-1 p-2 border rounded-lg w-full" value="{{ request('latitude') }}" required>
                </div>

                <div>
                    <label for="longitude" class="block font-medium text-gray-700">Longitude</label>
                    <input type="number" step="any" id="longitude" name="longitude"
                        class="mt-1 p-2 border rounded-lg w-full" value="{{ request('longitude') }}" required>
                </div>

                <div>
                    <label for="description" class="block font-medium text-gray-700">Opis</label>
                    <textarea id="description" name="description" rows="4" class="mt-1 p-2 border rounded-lg w-full" required></textarea>
                </div>

                <div>
                    <label for="start_date" class="block font-medium text-gray-700">Početak radova</label>
                    <input type="date" id="start_date" name="start_date" class="mt-1 p-2 border rounded-lg w-full"
                        required>
                </div>

                <div>
                    <label for="end_date" class="block font-medium text-gray-700">Kraj radova</label>
                    <input type="date" id="end_date" name="end_date" class="mt-1 p-2 border rounded-lg w-full"
                        required>
                </div>

                <div>
                    <label for="area" class="block font-medium text-gray-700">Površina</label>
                    <input type="number" step="any" id="area" name="area"
                        class="mt-1 p-2 border rounded-lg w-full" required>
                </div>

                <div>
                    <label for="floors" class="block font-medium text-gray-700">Broj spratova</label>
                    <input type="number" id="floors" name="floors" class="mt-1 p-2 border rounded-lg w-full"
                        required>
                </div>


                <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded-lg">Dodaj</button>
            </form>
        </div>
    </div>

    <script src='https://unpkg.com/leaflet@1.8.0/dist/leaflet.js' crossorigin=''></script>
    <script>
        let map;

        function initMap() {
            let southWest = L.latLng(44.683911, 17.07723);
            let northEast = L.latLng(44.867691, 17.393283);
            let bounds = L.latLngBounds(southWest, northEast);

            map = L.map("map-form", {
                center: {
                    lat: 44.2257001,
                    lng: 17.6245741
                },
                zoomControl: false,
                fullscreenControl: false,
                zoom: 8,
                maxZoom: 19,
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
        let marker = L.marker([44.778903, 17.198517]).addTo(map);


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
            updateMarker(lat, lng);
        });

        var updateMarkerByInputs = function() {
            return updateMarker($('#latitude').val(), $('#longitude').val());
        }
        $('#latitude').on('input', updateMarkerByInputs);
        $('#longitude').on('input', updateMarkerByInputs);
    </script>
</x-app-layout>
