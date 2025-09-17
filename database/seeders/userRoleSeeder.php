<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class userRoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('user_roles')->insert(array(
            0 =>
            array(

                'name' => 'Administrator',
                'description' => 'Responsible for managing users, roles, permissions, system settings, and overall maintenance.',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
                'color' => '8c8efa',
                'lock' => true
            ),
            1 =>
            array(

                'name' => 'Scholarship Staff',
                'description' => 'The management role defined in the Laboratory Module. This role has the full control on the monitoring and management of all laboratory transactions which includes cancellation of requests, samples or tests.',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
                'color' => 'eb67d1',
                'lock' => false
            ),
            2 =>
            array(

                'name' => 'PSTO Staff',
                'description' => 'This user role is responsible in receiving samples and managing transactions in the Laboratory Module from receiving to releasing of reports.',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
                'color' => 'ff0048',
                'lock' => false
            ),
            3 =>
            array(

                'name' => 'University Coordinator',
                'description' => 'This user role allows Lab Analysts to access the eULIMS specifically the Sample Tagging module.',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
                'color' => 'dbe051',
                'lock' => false
            ),
            4 =>
            array(

                'name' => 'Cashier',
                'description' => 'This user role is assigned for users to facilitate the collection and processing of payments and deposits and is only allowed to access the cashier module.',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
                'color' => 'ff8c00',
                'lock' => false
            ),
            5 =>
            array(

                'name' => 'Accountant',
                'description' => 'The user role defined in the Accounting Module for the monitoring of the issuance of the Order of Payment and Receipts.',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
                'color' => '7bd4c5',
                'lock' => false
            ),
            6 =>
            array(

                'name' => 'Scholarship Coordinator',
                'description' => 'Maintain accurate records and documentation of scholarship recipients.',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
                'color' => 'cb8fe3',
                'lock' => false
            ),
        ));
    }
}
