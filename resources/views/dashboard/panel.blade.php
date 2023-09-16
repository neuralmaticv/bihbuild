<x-app-layout>
    <div class="lg:flex-grow flex flex-col items-center justify-center">
        <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg lg:w-4/5 md:w-5/6 sm:w-5/6">
            <div class="m-10">
                <a href="/projects/create">
                    <button type="submit" class="px-4 py-2 text-black font-bold rounded-lg hover:text-white"
                        id="new-project-btn">
                        Novi projekat
                    </button>
                </a>
            </div>

            <div class="bg-orange-600 text-white flex flex-col" id="project-preview-section">
                <div class="p-8 flex flex-1 items-start overflow-auto">
                    <div class="flex-shrink-0 text-sm sticky top-0">
                        @foreach ($categories as $category)
                            <div class="flex items-center text-white mb-3">
                                <a href="#" class="category-link"
                                    data-category-id="{{ $category->id }}">{{ $category->name }}</a>
                                <span
                                    class="italic text-sm ml-1 text-white text-opacity-60">({{ $category->projects->count() }})</span>
                            </div>
                        @endforeach

                        <p>Legenda:</p>
                        <div class="text-xs text-white text-opacity-70">
                            <ul>
                                <li>
                                    <div class="w-2 h-2 rounded-full inline-block mr-1 item-dot-finished">
                                    </div>
                                    Projekat je završen
                                </li>
                                <li>
                                    <div class="w-2 h-2 rounded-full inline-block mr-1 item-dot-active">
                                    </div>
                                    Projekat je u izgradnji
                                </li>
                                <li>
                                    <div class="w-2 h-2 rounded-full inline-block mr-1 item-dot-planned">
                                    </div>
                                    Projekat je planiran
                                </li>
                                <li>
                                    <div class="w-2 h-2 rounded-full inline-block mr-1 item-dot-suspended">
                                    </div>
                                    Projekat je obustavljen
                                </li>
                            </ul>
                        </div>
                    </div>


                    <div class="flex-1 pl-10">
                        <div class="project-list">
                            <!-- // -->
                        </div>

                    </div>
                </div>
            </div>
            <div class="p-4">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-2 xl:grid-cols-2 gap-4">
                    @if ($user = auth()->user()->roles->contains('name', 'admin'))
                        <div class="p-4">
                            <div class="bg-white shadow-xl rounded-lg p-6 h-full">
                                <div class="card-body">
                                    <p class="font-bold">{{ $users_by_m->options['chart_title'] }}</p>
                                    {!! $users_by_m->renderHtml() !!}
                                </div>
                            </div>
                        </div>

                        <div class="p-4">
                            <div class="bg-white shadow-lg rounded-lg p-6">
                                <p class="font-bold">Registrovani korisnici i broj projekata</p>
                                <div class="card-body lg:max-h-80 md:max-h-40 sm:max-h-40 overflow-y-auto">
                                    <ul class="list-none p-0">
                                        @foreach ($users as $user)
                                            @if ($user->id !== auth()->user()->id && $user->name !== 'admin')
                                                <li
                                                    class="flex justify-between items-center p-4 bg-white shadow-md rounded-lg">
                                                    <span class="text-lg font-semibold">{{ $user->name }}</span>
                                                    <span class="flex items-center space-x-2">
                                                        <span
                                                            class="bg-orange-500 text-black py-2 px-2 rounded">{{ $user->projects->count() }}</span>
                                                        @if ($user->roles->contains('name', 'admin'))
                                                            <form method="POST"
                                                                action="{{ route('users.removeAdminRole', $user) }}">
                                                                @csrf
                                                                <button type="submit"
                                                                    class="btn btn-primary text-red-500 hover:text-red-700">
                                                                    <i class="material-icons">admin_panel_settings</i>
                                                                    Oduzmi privilegije</button>
                                                            </form>
                                                        @else
                                                            <form method="POST"
                                                                action="{{ route('users.addAdminRole', $user) }}">
                                                                @csrf
                                                                <button type="submit"
                                                                    class="btn btn-primary text-green-500 hover:text-green-700"><i
                                                                        class="material-icons">admin_panel_settings</i>
                                                                    Dodaj privilegije</button>
                                                            </form>
                                                        @endif
                                                    </span>
                                                </li>
                                            @endif
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>
                    @endif

                    <div class="p-4">
                        <div class="bg-white shadow-lg rounded-lg p-6 h-full">
                            <div class="card-body">
                                <p class="font-bold">{{ $projects_by_m->options['chart_title'] }}</p>
                                {!! $projects_by_m->renderHtml() !!}
                            </div>
                        </div>
                    </div>
                    <div class="p-4">
                        <div class="bg-white shadow-lg rounded-lg p-6 h-full">
                            <div class="card-body">
                                <p class="font-bold">{{ $projects_by_t->options['chart_title'] }}</p>
                                {!! $projects_by_t->renderHtml() !!}
                            </div>
                        </div>
                    </div>
                    <div class="p-4">
                        <div class="bg-white shadow-lg rounded-lg p-6 h-full">
                            <div class="card-body w-80 h-80">
                                <p class="font-bold">{{ $projects_by_status->options['chart_title'] }}</p>
                                {!! $projects_by_status->renderHtml() !!}
                            </div>
                        </div>
                    </div>
                    {!! $projects_by_status->renderChartJsLibrary() !!}
                    {!! $projects_by_status->renderJs() !!}
                    {!! $projects_by_m->renderJs() !!}
                    {!! $projects_by_t->renderJs() !!}

                    @if (auth()->user()->roles->contains('name', 'admin'))
                        {!! $users_by_m->renderJs() !!}
                    @endif
                </div>
            </div>
        </div>

        <script>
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
            const categoryLinks = document.querySelectorAll('.category-link');
            const projectList = document.querySelector('.project-list');
            let activeCategoryId = null;


            // attach click event to each category link
            categoryLinks.forEach(link => {
                link.addEventListener('click', async (event) => {
                    event.preventDefault();

                    const categoryId = link.getAttribute('data-category-id');

                    categoryLinks.forEach(otherLink => {
                        otherLink.classList.remove('active-category-link');
                    });

                    if (categoryId === activeCategoryId) {
                        // clicked on the same category, hide the projects and reset activeCategoryId
                        projectList.innerHTML = '';
                        activeCategoryId = null;

                        return;
                    }

                    const response = await fetch(`/panel/get-projects?category_id=${categoryId}`);
                    const projects = await response.json();


                    // show projects
                    projectList.innerHTML = projects.map(project => `
                                    <div class="flex mb-8">
                                        <div class="flex flex-col items-center mt-1 mr-2">
                                            <i class='material-icons' style='color:${projectStatusColor[project.status]}'">
                                                ${projectCategoryIcons[project.project_category_id]}
                                            </i>
                                        </div>
                                        <div class="flex-grow">
                                            <h3 class="text-sm mb-1 text-white font-bold">${project.name}</h3>
                                            <div class="text-sm text-white">
                                                Adresa: <span class="text-xs text-white text-opacity-70">${project.address}</span>
                                                | Početak radova: <span class="text-xs text-white text-opacity-70">${project.start_date}</span> 
                                                ${
                                                    project.end_date !== null ?
                                                    `| Kraj radova: <span class="text-xs text-white text-opacity-70">${project.end_date}</span>`:
                                                    '| Kraj radova: <span class="text-xs text-white text-opacity-70">nije poznat</span>'
                                                }
                                                ${
                                                    project.area !== null ?
                                                    `| Površina: <span class="text-xs text-white text-opacity-70">${project.area} m<sup>2</sup></span>`:
                                                    ''
                                                }
                                                ${
                                                    project.floors !== null ?
                                                    `| Spratnost: <span class="text-xs text-white text-opacity-70">${project.floors}</span>`:
                                                    ''
                                                }
                                            </div>
                                            <h4 class="text-xs text-white text-opacity-60 italic">${project.description}</h4>
                                        </div>
                                        
                                        <button class="text-slate-300 flex-shrink-0 ml-2">
                                            <a href="projects/${project.id}/edit" title="Uredi">
                                                <svg stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round"
                                                    stroke-linejoin="round" class="w-6 h-6" viewBox="0 0 24 24">
                                                    <circle cx="12" cy="12" r="1" />
                                                    <circle cx="19" cy="12" r="1" />
                                                    <circle cx="5" cy="12" r="1" />
                                                </svg>
                                            </a>
                                        </button>
                                    </div>
                                `).join('');
                    activeCategoryId = categoryId;
                    link.classList.add('active-category-link');
                });
            });
        </script>
</x-app-layout>
