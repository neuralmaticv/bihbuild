<x-app-layout>

    <div class="map-view">
        <div class="map-section">
            <div class="options-section">
                <button id="toggle-options" class="block lg:hidden flex items-center">
                    <i class="material-icons">filter_list</i> Filteri
                </button>

                <div id="options-menu" class="hidden lg:flex lg:justify-between">
                    <div class="lg:w-1/2 bg-white p-4 mb-4 lg:mb-0 lg:mr-5">
                        <h3 class="text-xl font-bold mb-2">Status:</h3>
                        <ul class="list-none lg:flex lg:flex-wrap">
                            <li class="mb-2 lg:mr-3 lg:inline-block">
                                <div class="w-2 h-2 rounded-full inline-block mr-1 item-dot">
                                </div><a href="#svi-projekti" id="all-projects">svi
                                    projekti</a>
                            </li>
                            <li class="mb-2 lg:mr-3 lg:inline-block">
                                <div class="w-2 h-2 rounded-full inline-block mr-1 item-dot-active">
                                </div><a href="#u-izgradnji" id="under-construction">u
                                    izgradnji</a>
                            </li>
                            <li class="mb-2 lg:mr-3 lg:inline-block">
                                <div class="w-2 h-2 rounded-full inline-block mr-1 item-dot-planned">
                                </div><a href="#planirani" id="planned">planirani</a>
                            </li>
                            <li class="mb-2 lg:mr-3 lg:inline-block">
                                <div class="w-2 h-2 rounded-full inline-block mr-1 item-dot-finished">
                                </div><a href="#zavrseni" id="finished">završeni</a>
                            </li>
                            <li class="mb-2 lg:mr-3 lg:inline-block">
                                <div class="w-2 h-2 rounded-full inline-block mr-1 item-dot-suspended">
                                </div><a href="#obustavjeni" id="suspended">obustavljeni</a>
                            </li>
                        </ul>
                        <h3 class="text-xl font-bold mb-2 mt-4">Kategorija:</h3>
                        <ul class="list-none lg:flex lg:flex-wrap">
                            <li class="mb-2 lg:mr-3 lg:inline-block">
                                <div class="w-2 h-2 rounded-full inline-block mr-1 item-dot"></div>
                                <a href="/map" id="category-all">Sve kategorije</a>
                            </li>
                            @foreach ($categories as $category)
                                <li class="mb-2 lg:mr-3 lg:inline-block">
                                    <div class="w-2 h-2 rounded-full inline-block mr-1 item-dot"></div>
                                    <a href="#{{ strtolower(str_replace('objekat', '', $category->name)) }}"
                                        id="category{{ $category->id }}">{{ str_replace('objekat', '', $category->name) }}</a>
                                </li>
                            @endforeach
                        </ul>

                    </div>
                    <div class="lg:w-1/2 bg-white p-4">
                        <h3 class="text-xl font-bold mb-2">Godina početka radova:</h3>
                        <ul class="list-none lg:flex lg:flex-wrap">
                            <li class="mb-2 lg:mr-3 lg:inline-block">
                                <div class="w-2 h-2 rounded-full inline-block mr-1 item-dot">
                                </div><a href="#2023" id="p23">2023</a>
                            </li>
                            <li class="mb-2 lg:mr-3 lg:inline-block">
                                <div class="w-2 h-2 rounded-full inline-block mr-1 item-dot">
                                </div><a href="#2022" id="p22">2022</a>
                            </li>
                            <li class="mb-2 lg:mr-3 lg:inline-block">
                                <div class="w-2 h-2 rounded-full inline-block mr-1 item-dot">
                                </div><a href="#2021" id="p21">2021</a>
                            </li>
                            <li class="mb-2 lg:mr-3 lg:inline-block">
                                <div class="w-2 h-2 rounded-full inline-block mr-1 item-dot">
                                </div><a href="#2020" id="p20">2020</a>
                            </li>
                            <li class="mb-2 lg:mr-3 lg:inline-block">
                                <div class="w-2 h-2 rounded-full inline-block mr-1 item-dot">
                                </div><a href="#before2020" id="p-before20">
                                    < 2020</a>
                            </li>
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

        const projectCategoryIcons = {
            1: "apartment",
            2: "corporate_fare",
            3: "hotel",
            4: "factory",
            5: "assured_workload",
            6: "engineering",
            7: "school",
            8: "museum",
        }

        const projectStatusColor = {
            "zavrsen": "#08a045",
            "u planu": "#8ecae6",
            "obustavljen": "#d62828",
            "u izgradnji": "#ffb703",
        }

        let originalMarkersData = @json($projects);
        let filteredMarkers = [];
        filteredMarkers = originalMarkersData;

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
                zoom: 7,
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
        function clearMarkers() {
            for (const marker of markers) {
                marker.remove();
            }
            markers = [];
        }

        const formatTime = (dateString) => {
            const date = new Date(dateString);
            const now = new Date();

            const diff = now - date;
            const seconds = Math.floor(diff / 1000);
            const minutes = Math.floor(seconds / 60);
            const hours = Math.floor(minutes / 60);
            const days = Math.floor(hours / 24);

            const options = {
                year: 'numeric',
                month: 'numeric',
                day: 'numeric'
            };

            const formattedDate = new Date(dateString).toLocaleDateString(undefined, options);
            const formattedTime = new Date(dateString).toLocaleTimeString();

            if (seconds < 60) {
                return `upravo sada (${formattedTime} - ${formattedDate})`;
            } else if (minutes < 60) {
                return `prije ${minutes}m (${formattedTime} - ${formattedDate})`;
            } else if (hours < 24) {
                return `prije ${hours}h (${formattedTime} - ${formattedDate})`;
            } else {
                return `prije ${days}d (${formattedTime} - ${formattedDate})`;
            }
        };


        function markerClicked(event, index, data) {
            const marker = markers[index];

            const popupContent = `
            <div class="p-4 rounded-lg shadow-amber-500 shadow-md custom-popup">
                    <h2 class="text-xl font-semibold mb-3">${data.name}</h2>
                    <p><b>Status:</b> ${data.status}</p>
                    <p><b>Adresa:</b> ${data.address}</p>
                    <p><b>Kategorija:</b> ${data.category.name}</p>
                    <p><b>Početak radova:</b> ${data.start_date}</p>
                    <p><b>Kraj radova:</b> ${data.end_date ? data.end_date : 'nepoznat'}</p>
                    ${data.area ? `<p><b>Površina:</b> ${data.area}</p>` : ''}
                    ${data.floors ? `<p><b>Spratnost:</b> ${data.floors}</p>` : ''}
                    <p><b>Opis:</b><br>${data.description}</</p>

                    @auth
                        <p><b>Objavio:</b> ${data.user.name}</p>
                        <hr class="border-t-2 border-amber-500 my-3">
                        <p><b>Objavljen:</b> ${formatTime(data.created_at)}</p>
                        <p><b>Posljednja izmjena:</b> ${formatTime(data.updated_at)}</p>
                        
                        
                        <a href="projects/${data.id}/edit" title="Uredi" class="flex items-center justify-end mt-3">
                            <i class="material-icons ml-1">edit</i>
                            Uredi
                        </a>
                    @endauth
                </div>
            `;

            const popup = L.popup({
                    closeButton: true,
                    className: 'custom-popup'
                })
                .setLatLng(marker.getLatLng())
                .setContent(popupContent)
                .openOn(map);
        }

        function generateMarker(data, position, index, categoryIconClass, statusColor) {
            const markerIcon = L.divIcon({
                className: 'custom-div-icon',
                html: `<div style='background-color:${statusColor};' class='marker-pin'></div><i class='material-icons'>${categoryIconClass}</i>`,
                iconSize: [30, 42],
                iconAnchor: [15, 42]
            });

            const marker = L.marker(position, {
                    icon: markerIcon
                })
                .on('click', (event) => markerClicked(event, index, data))

            return marker;
        }

        function initMarkers() {
            clearMarkers();

            for (let index = 0; index < filteredMarkers.length; index++) {

                const data = filteredMarkers[index];
                // console.log(data);

                const position = [data.latitude, data.longitude]
                const marker = generateMarker(data, position, index, projectCategoryIcons[data.project_category_id],
                    projectStatusColor[
                        data.status]);
                marker.addTo(map)
                map.panTo(position);
                markers.push(marker)
            }
        }


        function extractYearFromDate(dateString) {
            const date = new Date(dateString);
            return date.getFullYear();
        }

        function filterProjects(filterType) {
            clearMarkers();

            if (filterType === 'all') {
                filteredMarkers = originalMarkersData;
            } else if (filterType === 'construction') {
                filteredMarkers = originalMarkersData.filter(project => project.status === 'u izgradnji');
            } else if (filterType === 'planned') {
                filteredMarkers = originalMarkersData.filter(project => project.status === 'u planu');
            } else if (filterType === 'finished') {
                filteredMarkers = originalMarkersData.filter(project => project.status === 'zavrsen');
            } else if (filterType === 'suspended') {
                filteredMarkers = originalMarkersData.filter(project => project.status === 'obustavljen');
            } else if (filterType === 'final_year23') {
                filteredMarkers = originalMarkersData.filter(project => extractYearFromDate(project.start_date) === 2023);
            } else if (filterType === 'final_year22') {
                filteredMarkers = originalMarkersData.filter(project => extractYearFromDate(project.start_date) === 2022);
            } else if (filterType === 'final_year21') {
                filteredMarkers = originalMarkersData.filter(project => extractYearFromDate(project.start_date) === 2021);
            } else if (filterType === 'final_year20') {
                filteredMarkers = originalMarkersData.filter(project => extractYearFromDate(project.start_date) === 2020);
            } else if (filterType === 'final_year_before2020') {
                filteredMarkers = originalMarkersData.filter(project => extractYearFromDate(project.start_date) < 2020);
            } else if (filterType === 'category1') {
                filteredMarkers = originalMarkersData.filter(project => project.project_category_id === 1);
            } else if (filterType === 'category2') {
                filteredMarkers = originalMarkersData.filter(project => project.project_category_id === 2);
            } else if (filterType === 'category3') {
                filteredMarkers = originalMarkersData.filter(project => project.project_category_id === 3);
            } else if (filterType === 'category4') {
                filteredMarkers = originalMarkersData.filter(project => project.project_category_id === 4);
            } else if (filterType === 'category5') {
                filteredMarkers = originalMarkersData.filter(project => project.project_category_id === 5);
            } else if (filterType === 'category6') {
                filteredMarkers = originalMarkersData.filter(project => project.project_category_id === 6);
            } else if (filterType === 'category7') {
                filteredMarkers = originalMarkersData.filter(project => project.project_category_id === 7);
            } else if (filterType === 'category8') {
                filteredMarkers = originalMarkersData.filter(project => project.project_category_id === 8);
            }

            initMarkers();
        }

        // click event listeners for filter options
        document.getElementById('all-projects').addEventListener('click', () => filterProjects('all'));
        document.getElementById('under-construction').addEventListener('click', () => filterProjects('construction'));
        document.getElementById('planned').addEventListener('click', () => filterProjects('planned'));
        document.getElementById('finished').addEventListener('click', () => filterProjects('finished'));
        document.getElementById('suspended').addEventListener('click', () => filterProjects('suspended'));
        document.getElementById('p23').addEventListener('click', () => filterProjects('final_year23'));
        document.getElementById('p22').addEventListener('click', () => filterProjects('final_year22'));
        document.getElementById('p21').addEventListener('click', () => filterProjects('final_year21'));
        document.getElementById('p20').addEventListener('click', () => filterProjects('final_year20'));
        document.getElementById('p-before20').addEventListener('click', () => filterProjects('final_year_before2020'));

        @foreach ($categories as $category)
            document.getElementById('category{{ $category->id }}').addEventListener('click', () => filterProjects(
                'category{{ $category->id }}'));
        @endforeach

        document.addEventListener("DOMContentLoaded", function() {
            const toggleButton = document.getElementById("toggle-options");
            const optionsMenu = document.getElementById("options-menu");

            toggleButton.addEventListener("click", function() {
                // toggle the hidden class to show/hide the options menu
                optionsMenu.classList.toggle("hidden");
            });
        });
    </script>
</x-app-layout>
