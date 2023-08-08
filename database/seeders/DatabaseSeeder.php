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
        $adminUser = User::factory()->create([
            'name' => 'admin',
            'email' => 'admin@bihbuild.com',
            'password' => 'admin123',
        ]);

        $gublUser = User::factory()->create([
            'name' => 'Grad Banja Luka',
            'email' => 'info@banjaluka.rs.ba',
            'password' => 'gubanjaluka123',
        ]);

        $aragosta = User::factory()->create([
            'name' => 'Aragosta Invest',
            'email' => 'office@aragostainvest.com',
            'password' => 'aragosta123',
        ]);

        $admin = Role::create([
            'name' => 'admin',
            'description' => 'Administrator',
        ]);

        $user = Role::create([
            'name' => 'user',
            'description' => 'Korisnik',
        ]);

        DB::table('user_role')->insert([
            [
                'user_id' => $adminUser->id,
                'role_id' => $admin->id,
            ],
            [
                'user_id' => $gublUser->id,
                'role_id' => $user->id,
            ]
        ]);

        $stambeni = ProjectCategory::create([
            'name' => 'Stambeni objekat',
            'description' => 'Stambeni objekti, kuće, stambene zgrade/kompleksi i sl.',
        ]);

        $poslovni = ProjectCategory::create([
            'name' => 'Poslovni objekat',
            'description' => 'Poslovni objekti, poslovne zgrade/kompleksi,tržni centri i sl.',
        ]);

        $ugostiteljski = ProjectCategory::create([
            'name' => 'Ugostiteljski objekat',
            'description' => 'Ugostiteljski objekti, restorani, kafići, hoteli i sl.',
        ]);

        $industrijski = ProjectCategory::create([
            'name' => 'Industrijski objekat',
            'description' => 'Industrijski objekti, fabrike, proizvodni pogoni i sl.',
        ]);

        $javni = ProjectCategory::create([
            'name' => 'Javni objekat',
            'description' => 'Javni objekti, škole, vrtići, bolnice, muzeji, stadioni i sl.',
        ]);

        $infrastrukturni = ProjectCategory::create([
            'name' => 'Infrastrukturni objekat',
            'description' => 'Infrastrukturni objekti, putevi, mostovi, tuneli, vodovodne mreže i sl.',
        ]);


        $aragosta_spo1 = Project::create([
            'name' => 'SteLa',
            'address' => 'Branka Popovića',
            'latitude' => 44.805191,
            'longitude' => 17.208597,
            'description' => 'SteLa je savremeni stambeno-poslovni objekat koji čini jedna lamela, a koji će svojim dizajnom, savremenim materijalima i kvalitetnom gradnjom unaprijediti kvalitet stanovanja i urbanog života. Nalazi se na uglu ulica Branka Popovića i Despota Stefana Lazarevića, u naselju Lazarevo. Na pet etaža se nalazi 58 stanova strukture od dvosobnih do četvorosobnih. Poslovni prostori su u prizemlju, dok su parking mjesta obezbijeđena u podrumu.',
            'start_date' => '2023-07-01',
            'end_date' => '2025-07-01',
            'area' => 4235.00,
            'floors' => 5,
            'project_category_id' => $stambeni->id,
        ]);

        $aragosta_spo2 = Project::create([
            'name' => 'Neopolis',
            'address' => 'Skendera Kulenovića',
            'latitude' => 44.763043,
            'longitude' => 17.183248,
            'description' => 'Neopolis u ulici Skendera Kulenovića se nalazi na samo desetak minuta hoda od centra Banjaluke. Pozicioniran je u mirnom dijelu Banjaluke koji krasi mnoštvo zelenih površina, kao i šetališta.',
            'start_date' => '2023-07-01',
            'end_date' => '2025-07-01',
            'area' => 4235.00,
            'floors' => 5,
            'project_category_id' => $stambeni->id,
        ]);
        
        $aragosta_spo3 = Project::create([
            'name' => 'Casa Jelena 2',
            'address' => 'Boška Tošića',
            'latitude' => 44.762429,
            'longitude' => 17.199119,
            'description' => 'Lamela 2 kompleksa Casa Jelena čini ukupno 77 stanova na prizemlju i 7 stambenih etaža i parking mjesta na 2 podrumske etaže.',
            'start_date' => '2023-07-01',
            'end_date' => '2025-07-01',
            'area' => 4235.00,
            'floors' => 7,
            'project_category_id' => $stambeni->id,
        ]);

        $aragosta_spo4 = Project::create([
            'name' => 'Casa Jelena 3',
            'address' => 'Boška Tošića',
            'latitude' => 44.762137,
            'longitude' => 17.198922,
            'description' => 'Lamela 3 kompleksa Casa Jelena čini ukupno 67 stanova na prizemlju i 8 stambenih etaža i parking mjesta na 2 podrumske etaže.',
            'start_date' => '2023-07-01',
            'end_date' => '2025-07-01',
            'area' => 4235.00,
            'floors' => 8,
            'project_category_id' => $stambeni->id,
        ]);

        DB::table('user_project')->insert([
            [
                'user_id' => $aragosta->id,
                'project_id' => $aragosta_spo1->id,
            ],
            [
                'user_id' => $aragosta->id,
                'project_id' => $aragosta_spo2->id,
            ],
            [
                'user_id' => $aragosta->id,
                'project_id' => $aragosta_spo3->id,
            ],
            [
                'user_id' => $aragosta->id,
                'project_id' => $aragosta_spo4->id,
            ],
        ]);

        $rekonstrukcija1 = Project::create([
            'name' => 'Rekonstrukcija kuće Milanovića',
            'address' => 'Bana Milosavljevića 24',
            'latitude' => 44.773311,
            'longitude' => 17.193912,
            'description' => 'Kuća Milanovića je izgrađena negdje oko 1893. godine, još u periodu austro-ugarske vladavine na ovim prostorima. Građena je za potrebe ugledne banjalučke trgovačke porodice, a od tada do danas, kako su se mijenjale istorijske prilike, mijenjala se i njena namjena. Strategijom razvoja kulture do 2028. predviđeno da ova zgrada postane buduća "Banjalučka kuća knjige", centralna knjižara u kojoj će na jednom mestu biti okupljeni svi izdavači registrovani na teritoriji Banjaluke.',
            'start_date' => '2023-02-20',
            'end_date' => '2024-06-01',
            'area' => 4235.00,
            'floors' => 2,
            'project_category_id' => $javni->id,
        ]);

        $obnova1 = Project::create([
            'name' => 'Održavanje bedema i postavljanje osvjetljenja na tvrđavi Kastel',
            'address' => 'Banja Luka',
            'latitude' => 44.766592,
            'longitude' => 17.190667,
            'description' => 'Postavljanje dekorativnog osvjetljenja na tvrđavi Kastel.',
            'start_date' => '2023-06-24',
            'end_date' => '2023-10-01',
            'area' => 0,
            'floors' => 0,
            'project_category_id' => $javni->id,
        ]);

        $infrastruktura1 = Project::create([
            'name' => 'Izgradnja mosta preko rijeke Vrbas',
            'address' => 'naselje Česma',
            'latitude' => 44.781619,
            'longitude' => 17.221656,
            'description' => 'Izgradnja mosta preko rijeke Vrbas u naselju Česma. Dužina mosta je 172,7 metara i širina 16 metara sa dvije saobraćajne trake, obostranim pješačkim i biciklističkim stazama.',
            'start_date' => '2022-11-01',
            'end_date' => '2025-11-01',
            'area' => 0,
            'floors' => 0,
            'project_category_id' => $infrastrukturni->id,
        ]);

        DB::table('user_project')->insert([
            [
                'user_id' => $gublUser->id,
                'project_id' => $rekonstrukcija1->id,
            ],
            [
                'user_id' => $gublUser->id,
                'project_id' => $obnova1->id,
            ],
            [
                'user_id' => $gublUser->id,
                'project_id' => $infrastruktura1->id,
            ],
        ]);
    }
}
