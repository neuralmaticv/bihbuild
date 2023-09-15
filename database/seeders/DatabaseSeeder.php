<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Role;
use App\Models\User;
use App\Models\Project;
use App\Models\ProjectCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $adminRole = Role::create([
            'name' => 'admin',
            'description' => 'Administrator',
            'level' => 0,
        ]);

        $userRole = Role::create([
            'name' => 'user',
            'description' => 'Korisnik',
            'level' => 1,
        ]);

        $adminUser = User::factory()->create([
            'name' => 'admin',
            'email' => 'admin@bihbuild.com',
            'password' => 'admin123',
        ]);

        $gublUser = User::factory()->create([
            'name' => 'Grad Banja Luka',
            'email' => 'bl@bihbuild.com',
            'password' => 'gubanjaluka123',
        ]);

        $bdUser = User::factory()->create([
            'name' => 'Vlada Brčko distrikta',
            'email' => 'bd@bihbuild.com',
            'password' => 'brcko123',
        ]);

        $acfbihUser = User::factory()->create([
            'name' => 'Autoceste FBiH',
            'email' => 'ac@bihbuild.com',
            'password' => 'acbih123',
        ]);

        $aragostaUser = User::factory()->create([
            'name' => 'Aragosta Invest',
            'email' => 'aragosta@bihbuild.com',
            'password' => 'aragosta123',
        ]);

        $gradipUser = User::factory()->create([
            'name' => 'Gradip',
            'email' => 'gradip@bihbuild.com',
            'password' => 'gradip123',
        ]);

        $xyUser = User::factory()->create([
            'name' => 'XYLLION',
            'email' => 'xyllion@bihbuild.com',
            'password' => 'xyllion123',
        ]);

        $vlsUser = User::factory()->create([
            'name' => 'Velehem-S',
            'email' => 'velehem@bihbuild.com',
            'password' => 'velehem123',
        ]);

        $zepterUser = User::factory()->create([
            'name' => 'Zepter',
            'email' => 'zepter@bihbuild.com',
            'password' => 'zepter123',
        ]);

        DB::table('role_user')->insert([[
            'role_id' => $adminRole->id,
            'user_id' => $adminUser->id,
        ],
        [
            'role_id' => $userRole->id,
            'user_id' => $gublUser->id,
        ],
        [
            'role_id' => $userRole->id,
            'user_id' => $bdUser->id,
        ],
        [
            'role_id' => $userRole->id,
            'user_id' => $acfbihUser->id,
        ],
        [
            'role_id' => $userRole->id,
            'user_id' => $aragostaUser->id,
        ],
        [
            'role_id' => $userRole->id,
            'user_id' => $gradipUser->id,
        ],
        [
            'role_id' => $userRole->id,
            'user_id' => $xyUser->id,
        ],
        [
            'role_id' => $userRole->id,
            'user_id' => $vlsUser->id,
        ],
        [
            'role_id' => $userRole->id,
            'user_id' => $zepterUser->id,
        ]
        ]);

        $apartmentCategory = ProjectCategory::create([
            'name' => 'Stambeni objekat',
            'description' => 'Stambeni objekti, kuće, stambene zgrade/kompleksi i sl.',
        ]);

        $businessCategory = ProjectCategory::create([
            'name' => 'Poslovni objekat',
            'description' => 'Poslovni objekti, poslovne zgrade/kompleksi,tržni centri i sl.',
        ]);

        $hospitalityCategory = ProjectCategory::create([
            'name' => 'Ugostiteljski objekat',
            'description' => 'Ugostiteljski objekti, restorani, kafići, hoteli i sl.',
        ]);

        $industryCategory = ProjectCategory::create([
            'name' => 'Industrijski objekat',
            'description' => 'Industrijski objekti, fabrike, proizvodni pogoni i sl.',
        ]);

        $publicCategory = ProjectCategory::create([
            'name' => 'Javni objekat',
            'description' => 'Javni objekti, zdravstvene ustanove, državne institucije, sportski objekti i sl.',
        ]);

        $infrastructureCategory = ProjectCategory::create([
            'name' => 'Infrastrukturni objekat',
            'description' => 'Infrastrukturni objekti, putevi, mostovi, tuneli, vodovodne mreže i sl.',
        ]);

        $educationCategory = ProjectCategory::create([
            'name' => 'Obrazovni objekat',
            'description' => 'Obrazovni objekti, škole, vrtići, fakulteti i sl.',
        ]);

        $cultureCategory = ProjectCategory::create([
            'name' => 'Kulturni objekat',
            'description' => 'Kulturni objekti, pozorišta, bioskopi, galerije i sl.',
        ]);

        # Aragosta Invest
        $aragosta_spo1 = Project::create([
            'name' => 'SteLa',
            'status' => 'u izgradnji',
            'address' => 'Branka Popovića',
            'latitude' => 44.805191,
            'longitude' => 17.208597,
            'description' => 'SteLa je savremeni stambeno-poslovni objekat koji čini jedna lamela, a koji će svojim dizajnom, savremenim materijalima i kvalitetnom gradnjom unaprijediti kvalitet stanovanja i urbanog života. Nalazi se na uglu ulica Branka Popovića i Despota Stefana Lazarevića, u naselju Lazarevo. Na pet etaža se nalazi 58 stanova strukture od dvosobnih do četvorosobnih. Poslovni prostori su u prizemlju, dok su parking mjesta obezbijeđena u podrumu.',
            'start_date' => '2023-07-01',
            'end_date' => '2025-07-01',
            'area' => 4235.00,
            'floors' => 5,
            'project_category_id' => $apartmentCategory->id,
            'user_id' => $aragostaUser->id,
        ]);

        $aragosta_spo2 = Project::create([
            'name' => 'Neopolis',
            'status' => 'u izgradnji',
            'address' => 'Skendera Kulenovića',
            'latitude' => 44.763043,
            'longitude' => 17.183248,
            'description' => 'Neopolis u ulici Skendera Kulenovića se nalazi na samo desetak minuta hoda od centra Banjaluke. Pozicioniran je u mirnom dijelu Banjaluke koji krasi mnoštvo zelenih površina, kao i šetališta.',
            'start_date' => '2023-07-01',
            'end_date' => '2025-07-01',
            'area' => 4235.00,
            'floors' => 5,
            'project_category_id' => $apartmentCategory->id,
            'user_id' => $aragostaUser->id,
        ]);
        
        $aragosta_spo3 = Project::create([
            'name' => 'Casa Jelena 2',
            'status' => 'zavrsen',
            'address' => 'Boška Tošića',
            'latitude' => 44.762429,
            'longitude' => 17.199119,
            'description' => 'Lamela 2 kompleksa Casa Jelena čini ukupno 77 stanova na prizemlju i 7 stambenih etaža i parking mjesta na 2 podrumske etaže.',
            'start_date' => '2023-07-01',
            'end_date' => '2025-07-01',
            'area' => 4235.00,
            'floors' => 7,
            'project_category_id' => $apartmentCategory->id,
            'user_id' => $aragostaUser->id,
        ]);

        $aragosta_spo4 = Project::create([
            'name' => 'Casa Jelena 3',
            'status' => 'u izgradnji',
            'address' => 'Boška Tošića',
            'latitude' => 44.762137,
            'longitude' => 17.198922,
            'description' => 'Lamela 3 kompleksa Casa Jelena čini ukupno 67 stanova na prizemlju i 8 stambenih etaža i parking mjesta na 2 podrumske etaže.',
            'start_date' => '2023-07-01',
            'end_date' => '2025-07-01',
            'area' => 4235.00,
            'floors' => 8,
            'project_category_id' => $apartmentCategory->id,
            'user_id' => $aragostaUser->id,
        ]);


        # Gradip
        $gradip_spo1 = Project::create([
            'name' => 'Galop',
            'status' => 'zavrsen',
            'address' => 'Gavre Vučkovića',
            'latitude' => 44.769036,
            'longitude' => 17.199222,
            'description' => 'Stambeno - poslovni kompleks smješten na prostoru izmedju ulica Novice Cerovića i Gavre Vučkovića, u blizini Jevrejskog kulturnog centra, Venecija mosta, blizu centra grada, rijeke Vrbasa i Univerziteta, ovu lokaciju čini ovaj spoj veoma atraktivnom.',
            'start_date' => '2021-07-01',
            'end_date' => '2023-05-10',
            'area' => 4235.00,
            'floors' => 5,
            'project_category_id' => $apartmentCategory->id,
            'user_id' => $gradipUser->id,
        ]);

        $gradip_spo2 = Project::create([
            'name' => 'Galop 3',
            'status' => 'u izgradnji',
            'address' => 'Gavre Vučkovića',
            'latitude' =>  44.769616,
            'longitude' => 17.199190,
            'description' => 'Stambeno - poslovni kompleks smješten na prostoru izmedju ulica Novice Cerovića i Gavre Vučkovića, u blizini Jevrejskog kulturnog centra, Venecija mosta, blizu centra grada, rijeke Vrbasa i Univerziteta, ovu lokaciju čini ovaj spoj veoma atraktivnom.',
            'start_date' => '2023-08-10',
            'area' => 4235.00,
            'floors' => 4,
            'project_category_id' => $apartmentCategory->id,
            'user_id' => $gradipUser->id,
        ]);

        $gradip_hotel1 = Project::create([
            'name' => 'Banja u Šeheru',
            'status' => 'u izgradnji',
            'address' => 'Kragujevačkih i kraljevačkih žrtava', 
            'latitude' =>  44.747769,
            'longitude' =>  17.157341,
            'description' => 'Rekonstrukcija Banjsko-rekreativnog centra u Srpskim Toplicama - Šeher',
            'start_date' => '2021-04-15',
            'end_date' => '2024-02-01',
            'area' => 7365.00,
            'floors' => 3,
            'project_category_id' => $hospitalityCategory->id,
            'user_id' => $gradipUser->id,
        ]);

        
        # Banja Luka
        $gubl_rekonstrukcija1 = Project::create([
            'name' => 'Rekonstrukcija kuće Milanovića',
            'status' => 'u izgradnji',
            'address' => 'Bana Milosavljevića 24',
            'latitude' => 44.773311,
            'longitude' => 17.193912,
            'description' => 'Kuća Milanovića je izgrađena negdje oko 1893. godine, još u periodu austro-ugarske vladavine na ovim prostorima. Građena je za potrebe ugledne banjalučke trgovačke porodice, a od tada do danas, kako su se mijenjale istorijske prilike, mijenjala se i njena namjena. Strategijom razvoja kulture do 2028. predviđeno da ova zgrada postane buduća "Banjalučka kuća knjige", centralna knjižara u kojoj će na jednom mestu biti okupljeni svi izdavači registrovani na teritoriji Banjaluke.',
            'start_date' => '2023-02-20',
            'end_date' => '2024-06-01',
            'area' => 4235.00,
            'floors' => 2,
            'project_category_id' => $cultureCategory->id,
            'user_id' => $gublUser->id,
        ]);

        $gubl_rekonstrukcija2 = Project::create([
            'name' => 'Održavanje bedema i postavljanje osvjetljenja na tvrđavi Kastel',
            'status' => 'u izgradnji',
            'address' => 'Banja Luka',
            'latitude' => 44.766592,
            'longitude' => 17.190667,
            'description' => 'Postavljanje dekorativnog osvjetljenja na tvrđavi Kastel.',
            'start_date' => '2023-06-24',
            'end_date' => '2023-10-01',
            'project_category_id' => $publicCategory->id,
            'user_id' => $gublUser->id,
        ]);

        $gubl_infrastruktura1 = Project::create([
            'name' => 'Izgradnja mosta preko rijeke Vrbas',
            'status' => 'u izgradnji',
            'address' => 'naselje Česma',
            'latitude' => 44.781619,
            'longitude' => 17.221656,
            'description' => 'Izgradnja mosta preko rijeke Vrbas u naselju Česma. Dužina mosta je 172,7 metara i širina 16 metara sa dvije saobraćajne trake, obostranim pješačkim i biciklističkim stazama.',
            'start_date' => '2022-11-01',
            'end_date' => '2025-11-01',
            'project_category_id' => $infrastructureCategory->id,
            'user_id' => $gublUser->id,
        ]);

        $gubl_infrastruktura2 = Project::create([
            'name' => 'Izgradnja pješačkih i biciklističkih staza',
            'status' => 'u izgradnji',
            'address' => 'naselje Derviši',
            'latitude' => 44.831831,
            'longitude' =>  17.218586,
            'description' => 'Izgradnja trotoara i biciklističke staze do opštine Laktaši.',
            'start_date' => '2023-06-01',
            'end_date' => '2023-10-01',
            'project_category_id' => $infrastructureCategory->id,
            'user_id' => $gublUser->id,
        ]);

        $gubl_infrastruktura3 = Project::create([
            'name' => 'Izgradnja turbo kružnog toka',
            'status' => 'zavrsen',
            'address' => 'raskrsnica Ulice olimpijskih pobjednika i Gundulićeve ulice',
            'latitude' =>  44.778500, 
            'longitude' =>  17.202952,
            'description' => 'Kružni tok koji reguliše saobraćaj između Gundulićeve ulice, Ulice olimpijskih pobjednika, pa sve do istočnog tranzita.',
            'start_date' => '2023-03-10',
            'end_date' => '2023-04-13',
            'project_category_id' => $infrastructureCategory->id,
            'user_id' => $gublUser->id,
        ]);

        $gubl_infrastruktura4 = Project::create([
            'name' => 'Izgradnja kružnog toka',
            'status' => 'u izgradnji',
            'address' => 'raskrsnica ulica: Kralja Petra I Karađorđevića, Bulevar cara Dušana, Tržnička, Zdravka Čelara i Teodora Kolokotronisa',
            'latitude' =>  44.767958,
            'longitude' =>  17.188081,
            'description' => 'Izgradnja najvećeg kružnog toka sa parkom',
            'start_date' => '2023-09-11',
            'project_category_id' => $infrastructureCategory->id,
            'user_id' => $gublUser->id,
        ]);

        $gubl_infrastruktura5 = Project::create([
            'name' => 'Izgradnja kružnog toka',
            'status' => 'u izgradnji',
            'address' => 'raskrsnica ulica: Bulevar cara Dušana, Kninska i Vojvode Momčila',
            'latitude' =>  44.768971,
            'longitude' =>  17.186539,
            'description' => 'Izgradnja montažnog kružnog toka',
            'start_date' => '2023-09-04',
            'project_category_id' => $infrastructureCategory->id,
            'user_id' => $gublUser->id,
        ]);

        $gubl_poslovni = Project::create([
            'name' => 'Naučno-tehnološki park',
            'status' => 'u planu',
            'address' => 'Kampus Univerziteta u Banjoj Luci',
            'latitude' =>  44.772876,
            'longitude' =>  17.211038,
            'description' => 'NTP Banja Luka',
            'floors' => 4,
            'start_date' => '2024-05-05',
            'project_category_id' => $educationCategory->id,
            'user_id' => $gublUser->id,
        ]);

        $bl_hotel1 = Project::create([
            'name' => 'Hotel Palas',
            'status' => 'u izgradnji',
            'address' => 'Banja Luka',
            'latitude' =>  44.769577,
            'longitude' =>  17.189128,
            'description' => 'Izgradnja hotela visokog više od stotinu metara sa spa centrom, restoranom, vidikovcem, kongresnom dvoranom.',
            'floors' => 15,
            'start_date' => '2023-05-19',
            'end_date' => '2025-05-01',
            'project_category_id' => $hospitalityCategory->id,
            'user_id' => $zepterUser->id,
        ]);

        $bl_poslovni1 = Project::create([
            'name' => 'Poslovni kompleks Zenit',
            'status' => 'zavrsen',
            'address' => 'Banja Luka',
            'latitude' =>  44.776644,
            'longitude' =>  17.197973,
            'description' => 'Poslovni kompleks u blizini Administrativnog centra RS i TC Zenit.',
            'floors' => 6,
            'start_date' => '2019-04-01',
            'end_date' => '2021-01-01',
            'project_category_id' => $businessCategory->id,
            'user_id' => $vlsUser->id,
        ]);


        # Sarajevo
        $sarajevo_spo1 = Project::create([
            'name' => 'Roof Gardens',
            'status' => 'u izgradnji',
            'address' => 'Sarajevo - Trebević', 
            'latitude' => 43.844036,
            'longitude' =>  18.420087,
            'description' => 'Roof Gardens se prostire na skoro 30 hiljada kvadratnih metara i raspolagati će sa 126 stanova i pratećim poslovnim segmentom.',
            'start_date' => '2021-06-19',
            'end_date' => '2025-07-01',
            'area' => 29500.00,
            'floors' => 6,
            'project_category_id' => $apartmentCategory->id,
            'user_id' => $xyUser->id,
        ]);


        # AC FBiH
        $acfbih_infrastruktura1 = Project::create([
            'name' => 'Most Počitelj',
            'status' => 'u izgradnji',
            'address' => 'Počitelj',
            'latitude' =>  43.149726,
            'longitude' =>  17.736058,
            'description' => 'Most Počitelj dužine 980 m. Most Počitelj je kontinurani prednapeti armiranobetonski most sandučastog poprečnog presjeka, građen tehnologijom slobodne konzolne gradnje. Stubovi mosta su visoki 92,97,92,91,88 i 66 m.',
            'start_date' => '2019-06-18',
            'project_category_id' => $infrastructureCategory->id,
            'user_id' => $acfbihUser->id,
        ]);

        $acfbih_infrastruktura2 = Project::create([
            'name' => 'Poddionica Koridora 5c - Vranduk - Ponirak',
            'status' => 'obustavljen',
            'address' => 'Zenica',
            'latitude' =>  44.297315,
            'longitude' =>  17.920156,
            'description' => 'Trasa autoceste poddionica Vranduk - Ponirak je dio dionice Poprikuše - Zenica sjever (Donja Gračanica) koja se na sjeveru nastavlja na poddionicu Nemila - Vranduk i na jugu na poddionicu Ponirak - Vraca. Ukupna dužina dionice prema projektu iznosi 5.3 km.',
            'start_date' => '2019-05-15',
            'project_category_id' => $infrastructureCategory->id,
            'user_id' => $acfbihUser->id,
        ]);


        # Brčko distrikt
        $bd_infrastruktura1 = Project::create([
            'name' => 'Rekonsrukcija Luke Brčko',
            'status' => 'u izgradnji',
            'address' => 'Brčko',
            'latitude' =>  44.875941,
            'longitude' =>  18.820958,
            'description' => 'Projekat revitalizacije kapaciteta Luke Brčko i njena rekonstrukcija.',
            'start_date' => '2022-03-10',
            'project_category_id' => $industryCategory->id,
            'user_id' => $bdUser->id,
        ]);

        $bd_infrastruktura2 = Project::create([
            'name' => 'Obilaznica oko Brčkog',
            'status' => 'zavrsen',
            'address' => 'Brčko',
            'latitude' =>  44.831790,
            'longitude' =>  18.797805,
            'description' => 'Obilaznica oko grada Brčko, duga 18,86km',
            'start_date' => '2015-08-01',
            'end_date' => '2019-07-12',
            'project_category_id' => $infrastructureCategory->id,
            'user_id' => $bdUser->id,
        ]);
    }
}
