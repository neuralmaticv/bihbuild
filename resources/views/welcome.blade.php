<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="icon" href="{{ asset('storage/icons/icons8-brick-wall-ios-16-16.png') }}" />
    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />

    <!-- Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="antialiased">
    @include('layouts.navigation')
    <div class="heading">
        <img src={{ asset('storage/images/bih_build.jpg') }} alt="BIH Build landing image">
    </div>
    <div
        class="flex sm:justify-center sm:items-center min-h-screen bg-dots-darker bg-center bg-gray-100 dark:bg-dots-lighter dark:bg-gray-900 selection:bg-orange-500 selection:text-white">
        <div class="max-w-7xl mx-auto p-6 lg:p-8">
            <div class="mt-16">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 lg:gap-20">
                    <div
                        class="scale-100 p-6 bg-white dark:bg-gray-800/50 dark:bg-gradient-to-bl from-gray-700/50 via-transparent dark:ring-1 dark:ring-inset dark:ring-white/5 rounded-lg shadow-2xl shadow-gray-500/20 dark:shadow-none flex motion-safe:hover:scale-[1.01] transition-all duration-250 focus:outline focus:outline-2 focus:outline-red-500">
                        <div>
                            <div
                                class="h-16 w-16 bg-gray-50 dark:bg-gray-800/20 flex items-center justify-center rounded-full">
                                <svg version="1.1" id="Uploaded to svgrepo.com" xmlns="http://www.w3.org/2000/svg"
                                    xmlns:xlink="http://www.w3.org/1999/xlink" width="45px" height="45px"
                                    viewBox="0 0 32 32" xml:space="preserve">
                                    <style type="text/css">
                                        .sharpcorners_een {
                                            fill: #fca311;
                                            ;
                                        }

                                        .st0 {
                                            fill: #0B1719;
                                        }
                                    </style>
                                    <path class="sharpcorners_een"
                                        d="M20,12H4V6h16V12z M21,6v6h7V6H21z M4,26h16v-6H4V26z M21,26h7v-6h-7V26z M12,19h16v-6H12V19z
	 M11,13H4v6h7V13z" />
                                </svg>
                            </div>

                            <h2 class="mt-6 text-xl font-semibold text-gray-900 dark:text-white">O projektu BiH Build
                            </h2>

                            <p class="mt-4 text-gray-500 dark:text-gray-400 text-sm leading-relaxed">
                                Naša stranica je posvećena povezivanju građevinskih entuzijasta, profesionalaca i
                                znatiželjnika kako bi zajedno istraživali svijet građevinarstva u Bosni i Hercegovini.
                                Ovdje ćete naći sve što vam je potrebno kako biste ostali u toku s najnovijim
                                građevinskim projektima u zemlji.
                            </p>
                        </div>
                    </div>

                    <div
                        class="scale-100 p-6 bg-white dark:bg-gray-800/50 dark:bg-gradient-to-bl from-gray-700/50 via-transparent dark:ring-1 dark:ring-inset dark:ring-white/5 rounded-lg shadow-2xl shadow-gray-500/20 dark:shadow-none flex motion-safe:hover:scale-[1.01] transition-all duration-250 focus:outline focus:outline-2 focus:outline-red-500">
                        <div>
                            <div
                                class="h-16 w-16 bg-gray-50 dark:bg-gray-800/20 flex items-center justify-center rounded-full">
                                <svg fill="#fca311" width="45px" height="45px" viewBox="0 0 24 24"
                                    xmlns="http://www.w3.org/2000/svg" data-name="Layer 1">
                                    <path
                                        d="M20,9.67V9.5a7.95,7.95,0,0,0-5.59-7.62l-.06,0a8.32,8.32,0,0,0-2.59-.36A8.21,8.21,0,0,0,4,9.67a3,3,0,0,0,0,5.66,8,8,0,0,0,8,7.17h.23a8.13,8.13,0,0,0,7.68-7.16A3,3,0,0,0,20,9.67ZM12.18,20.5a6,6,0,0,1-6.09-5H17.86A6.09,6.09,0,0,1,12.18,20.5Zm6.82-7H5a1,1,0,0,1,0-2H7a1,1,0,0,0,0-2H6A6.4,6.4,0,0,1,9,4.35V7.5a1,1,0,0,0,2,0V3.59a7.34,7.34,0,0,1,.82-.09H12a6.64,6.64,0,0,1,1,.09V7.5a1,1,0,0,0,2,0V4.32a6.65,6.65,0,0,1,1.18.87A6,6,0,0,1,18,9.5H17a1,1,0,0,0,0,2h2a1,1,0,0,1,0,2Z" />
                                </svg>
                            </div>

                            <h2 class="mt-6 text-xl font-semibold text-gray-900 dark:text-white"> Priključite se
                                projektu BiH Build
                            </h2>

                            <p class="mt-4 text-gray-500 dark:text-gray-400 text-sm leading-relaxed">
                                Naša građevinska mapa svakodnevno raste. Uz vašu pomoć, biće još preciznija i
                                ažurnija. Ako ste primijetili novo gradilište bilo gdje u Bosni i Hercegovini,
                                obavijestite nas o njegovoj lokaciji! Pošaljite nam sve informacije koje imate,
                                uključujući tačnu adresu, a posebno ćemo cijeniti ako nam pošaljete i fotografije. Vaš
                                doprinos pomaže nam da bolje pratimo građevinske projekte u našem okruženju. <br>
                                Informacije možete i sami unijeti u našu bazu podataka, a mi ćemo ih provjeriti, prvo je
                                potrebno da se
                                <a href="/register" class="text-red-500 hover:text-red-700">registrujete</a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('layouts.footer')

</body>

</html>
