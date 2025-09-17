<?php

namespace Database\Seeders;

use App\Models\User;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\ScholarsProfile;


class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        $this->call([
            agenciesSeeder::class,
        ]);
        $this->call([
            userRoleSeeder::class,
        ]);




        DB::table('users')->insert([
            'status' => 'active',
            'email' => 'dalitjohnrey@gmail.com',
            'password' => bcrypt('@dmin123'),
            'role_id' => 1,
            'email_verified_at' => '2024-05-15 08:46:33',
            'created_at' => now(),
            'updated_at' => now()
        ]);



        DB::table('users')->insert([
            'status' => 'active',
            'email' => 'mrcapistrano@sei.dost.gov.ph',
            'password' => bcrypt('mrcapistrano'),
            'role_id' => 1,
            'email_verified_at' => '2024-05-15 08:46:33',
            'created_at' => now(),
            'updated_at' => now()
        ]);

        DB::table('users')->insert([
            'status' => 'active',
            'email' => 'jrcastanares@sei.dost.gov.ph',
            'password' => bcrypt('Test123456'),
            'role_id' => 1,
            'email_verified_at' => '2024-05-15 08:46:33',
            'created_at' => now(),
            'updated_at' => now()
        ]);


        DB::table('user_profile')->insert([
            'user_id' => 1,
            'fname' => 'John Rey',
            'mname' => 'Mangampo',
            'lname' => 'Dalit',
            'agencies_id' => 17,
            'designation' => 'Project Technical Assistant VI',
            'contact_number' => '09123456789',
            'avatar' => null,
            'sex' => 'Male',
            'created_at' => now(),
            'updated_at' => now()

        ]);

        DB::table('user_profile')->insert([
            'user_id' => 2,
            'fname' => 'Mark John Paul',
            'mname' => 'R',
            'lname' => 'Capistrano',
            'agencies_id' => 17,
            'designation' => 'Senior Science Research Specialist',
            'contact_number' => '09312313139',
            'avatar' => null,
            'sex' => 'Male',
            'created_at' => now(),
            'updated_at' => now()

        ]);



        DB::table('user_profile')->insert([
            'user_id' => 3,
            'fname' => 'Jonathan',
            'mname' => 'R',
            'lname' => 'Castanares',
            'agencies_id' => 17,
            'designation' => 'Project Technical Assistant VI',
            'contact_number' => '09313213139',
            'avatar' => null,
            'sex' => 'Male',
            'created_at' => now(),
            'updated_at' => now()

        ]);



        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        ScholarsProfile::factory()->count(10)->create();

        $this->call(LocationRegionsTableSeeder::class);
        $this->call(LocationProvincesTableSeeder::class);
        $this->call(LocationMunicipalitiesTableSeeder::class);
        $this->call(LocationBarangayTableSeeder::class);

        $this->call(ListDropdownsTableSeeder::class);
        $this->call(ListStatusesTableSeeder::class);
        $this->call(ListPrivilegesTableSeeder::class);
        $this->call(ListProgramsTableSeeder::class);
        $this->call(ListCoursesTableSeeder::class);

        $this->call(SchoolsTableSeeder::class);
        $this->call(SchoolCampusesTableSeeder::class);
        $this->call(SchoolAddressesTableSeeder::class);
        $this->call(SchoolCampusCoursesTableSeeder::class);
        $this->call(SchoolCampusGradingsTableSeeder::class);
        $this->call(SchoolCampusNamesTableSeeder::class);
    }
}
