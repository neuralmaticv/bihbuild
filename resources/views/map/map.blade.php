<x-app-layout>

    <div class="map-view">
        <div class="map-section">
            <div class="options-section">
                <h2>Izaberite prikaz</h2>
                <div class="filters">
                    <div>
                        <h3>Projekti</h3>
                        <ul>
                            <li><a href="#" id="all-projects">Svi projekti</a></li>
                            <li><a href="#" id="user-projects">Samo korisnički projekti</a></li>
                        </ul>
                    </div>
                    <div>
                        <h3>Status projekta</h3>
                        <ul>
                            <li><a href="#" id="all-projects">u izgradnji</a></li>
                            <li><a href="#" id="user-projects">u planu</a></li>
                            <li><a href="#" id="user-projects">završeno</a></li>
                            <li><a href="#" id="user-projects">obustavljeno</a></li>
                        </ul>
                    </div>
                    <div>
                        <h3>Godina izgradnje</h3>
                        <ul>
                            <li><a href="#" id="all-projects">2023</a></li>
                            <li><a href="#" id="user-projects">2022</a></li>
                            <li><a href="#" id="user-projects">2021</a></li>
                            <li><a href="#" id="user-projects">2020</a></li>
                        </ul>
                    </div>
                </div>
            </div>

            <div id='map-container'></div>
        </div>
    </div>



    <script src='https://unpkg.com/leaflet@1.8.0/dist/leaflet.js' crossorigin=''></script>
    <script>
        const mapboxURL = `https://api.mapbox.com/styles/v1/{id}/tiles/{z}/{x}/{y}?access_token=$('MAPBOX_API_KEY')`;
        const attribution =
            'Map data &copy; <a href="https://www.openstreetmap.org/">OpenStreetMap</a> contributors, ' +
            '<a href="https://creativecommons.org/licenses/by-sa/2.0/">CC-BY-SA</a>, ' +
            'Imagery © <a href="https://www.mapbox.com/">Mapbox</a>';

        let map, markers = [];

        let apartmentIcon = L.divIcon({
            className: 'custom-div-icon',
            html: "<div class='marker-pin'></div><i class='material-icons'>apartment</i>",
            iconSize: [30, 42],
            iconAnchor: [15, 42]
        });

        // let apartmentIcon = L.divIcon({
        //     className: 'custom-div-icon',
        //     html: "<div style='background-color:#c30b82;' class='marker-pin'></div><i class='material-icons'>apartment</i>",
        //     iconSize: [30, 42],
        //     iconAnchor: [15, 42]
        // });

        // let apartmentIcon = L.divIcon({
        //     className: 'custom-div-icon',
        //     html: "<div style='background-color:#c30b82;' class='marker-pin'></div><i class='material-icons'>apartment</i>",
        //     iconSize: [30, 42],
        //     iconAnchor: [15, 42]
        // });

        function initMap() {
            let southWest = L.latLng(44.683911, 17.07723);
            let northEast = L.latLng(44.867691, 17.393283);
            let bounds = L.latLngBounds(southWest, northEast);

            map = L.map("map-container", {
                center: {
                    lat: 44.2257001,
                    lng: 17.6245741
                },
                zoomControl: false,
                zoom: 8,
                maxZoom: 19,
                minZoom: 5,
            });

            let overlays = {};
            let baselayers = {
                OpenStreetMap: L.tileLayer(
                    "https://tile.openstreetmap.org/{z}/{x}/{y}.png", {
                        maxZoom: 19,
                        attribution: '&copy; <a href="http://www.openstreetmap.org/copyright">OpenStreetMap</a>',
                    }
                ),
                "Svijetli režim 1": L.tileLayer(mapboxURL, {
                    id: "mapbox/streets-v9",
                    tileSize: 512,
                    maxZoom: 17,
                    zoomOffset: -1,
                    attribution: attribution,
                }),

                "Svijetli režim 2": L.tileLayer(mapboxURL, {
                    id: "mapbox/light-v10",
                    tileSize: 512,
                    maxZoom: 17,
                    zoomOffset: -1,
                    attribution: attribution,
                }),

                "Tamni režim": L.tileLayer(mapboxURL, {
                    id: "mapbox/dark-v10",
                    tileSize: 512,
                    maxZoom: 17,
                    zoomOffset: -1,
                    attribution: attribution,
                }),
            };
            baselayers["OpenStreetMap"].addTo(map);

            L.control
                .zoom({
                    position: "bottomright",
                })
                .addTo(map);

            let layerControl = L.control
                .layers(baselayers, overlays, {
                    position: "bottomright"
                })
                .addTo(map);

            initMarkers();
        }

        initMap()


        /*
        ===================================================================================================
        ======================================== MARKERS ==================================================
        ===================================================================================================
        */
        //let originalMarkersData = <?php echo json_encode($projects); ?>;
        // let originalMarkersData = @json($projects);
        // let filteredMarkers = originalMarkersData;
        let originalMarkersData = [];

        function initMarkers() {
            filteredMarkers = @json($projects);;

            for (let index = 0; index < filteredMarkers.length; index++) {

                const data = filteredMarkers[index];
                console.log(data);

                const position = [data.latitude, data.longitude]
                const marker = generateMarker(data, position, index);
                marker.addTo(map).bindPopup(`${data.name}<br>${data.address}<br>${data.area}<br>${data.floors}`);
                map.panTo(position);
                markers.push(marker)
            }
        }

        function generateMarker(data, position, index) {
            const marker = L.marker(position, {
                    icon: apartmentIcon,
                    draggable: data.draggable
                })
                .on('click', (event) => markerClicked(event, index))
                .on('dragend', (event) => markerDragEnd(event, index));

            return marker;
        }

        function mapClicked($event) {
            console.log(map);
            console.log($event.latlng.lat, $event.latlng.lng);
        }

        function markerDragEnd($event, index) {
            console.log(map);
            console.log($event.target.getLatLng());
        }

        // click event listeners for filter options
        document.getElementById('all-projects').addEventListener('click', () => filterProjects('all'));
        document.getElementById('user-projects').addEventListener('click', () => filterProjects('user'));

        function filterProjects(filterType) {
            clearMarkers();
            if (filterType === 'all') {
                filteredMarkers = originalMarkersData;
            } else if (filterType === 'user') {
                filteredMarkers = originalMarkersData.filter(marker => marker.user_created ===
                    1); // TOOD: 
            }
            initMarkers();
        }

        function clearMarkers() {
            for (const marker of markers) {
                marker.remove();
            }
            markers = [];
        }
    </script>
</x-app-layout>
