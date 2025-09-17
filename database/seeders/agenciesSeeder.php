<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class agenciesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('user_agencies')->insert(array(
            0 =>
            array(
                'id' => 1,
                'name' => 'Department of Science and Technology - I',
                'region_code' => 'R1',
                'acronym' => 'DOST-I',
                'status' => 'active',
                'created_at' => '2024-10-03 13:22:46',
                'updated_at' => '2024-10-03 13:22:46',
            ),
            1 =>
            array(
                'id' => 2,
                'name' => 'Department of Science and Technology - II',
                'region_code' => 'R2',
                'acronym' => 'DOST-II',
                'status' => 'active',
                'created_at' => '2024-10-03 13:23:49',
                'updated_at' => '2024-10-03 13:23:49',
            ),
            2 =>
            array(
                'id' => 3,
                'name' => 'Department of Science and Technology - III',
                'region_code' => 'R3',
                'acronym' => 'DOST-III',
                'status' => 'active',
                'created_at' => '2024-10-03 13:26:02',
                'updated_at' => '2024-10-03 13:26:02',
            ),
            3 =>
            array(
                'id' => 4,
                'name' => 'Department of Science and Technology - IVA',
                'region_code' => 'CALABARZON',
                'acronym' => 'DOST-IVA',
                'status' => 'active',
                'created_at' => '2024-10-03 13:26:36',
                'updated_at' => '2024-10-03 13:26:36',
            ),
            4 =>
            array(
                'id' => 5,
                'name' => 'Department of Science and Technology - IVB',
                'region_code' => 'MIMAROPA',
                'acronym' => 'DOST-IVB',
                'status' => 'active',
                'created_at' => '2024-10-03 13:26:58',
                'updated_at' => '2024-10-03 13:26:58',
            ),
            5 =>
            array(
                'id' => 6,
                'name' => 'Department of Science and Technology - V',
                'region_code' => 'R5',
                'acronym' => 'DOST-V',
                'status' => 'active',
                'created_at' => '2024-10-03 13:27:17',
                'updated_at' => '2024-10-03 13:27:17',
            ),
            6 =>
            array(
                'id' => 7,
                'name' => 'Department of Science and Technology - VI',
                'region_code' => 'R6',
                'acronym' => 'DOST-VI',
                'status' => 'active',
                'created_at' => '2024-10-03 13:27:37',
                'updated_at' => '2024-10-03 13:27:37',
            ),
            7 =>
            array(
                'id' => 8,
                'name' => 'Department of Science and Technology - VII',
                'region_code' => 'R7',
                'acronym' => 'DOST-VII',
                'status' => 'active',
                'created_at' => '2024-10-03 13:27:50',
                'updated_at' => '2024-10-03 13:27:50',
            ),
            8 =>
            array(
                'id' => 9,
                'name' => 'Department of Science and Technology - VIII',
                'region_code' => 'R8',
                'acronym' => 'DOST-VIII',
                'status' => 'active',
                'created_at' => '2024-10-03 13:28:06',
                'updated_at' => '2024-10-03 13:28:06',
            ),
            9 =>
            array(
                'id' => 10,
                'name' => 'Department of Science and Technology - IX',
                'region_code' => 'R9',
                'acronym' => 'DOST-IX',
                'status' => 'active',
                'created_at' => '2024-10-03 13:28:22',
                'updated_at' => '2024-10-03 13:28:22',
            ),
            10 =>
            array(
                'id' => 11,
                'name' => 'Department of Science and Technology - X',
                'region_code' => 'R10',
                'acronym' => 'DOST-X',
                'status' => 'active',
                'created_at' => '2024-10-03 13:28:35',
                'updated_at' => '2024-10-03 13:28:35',
            ),
            11 =>
            array(
                'id' => 12,
                'name' => 'Department of Science and Technology - XI',
                'region_code' => 'R11',
                'acronym' => 'DOST-XI',
                'status' => 'active',
                'created_at' => '2024-10-03 13:29:00',
                'updated_at' => '2024-10-03 13:29:00',
            ),
            12 =>
            array(
                'id' => 13,
                'name' => 'Department of Science and Technology - XII',
                'region_code' => 'R12',
                'acronym' => 'DOST-XII',
                'status' => 'active',
                'created_at' => '2024-10-03 13:29:28',
                'updated_at' => '2024-10-03 13:29:28',
            ),
            13 =>
            array(
                'id' => 14,
                'name' => 'Department of Science and Technology - CARAGA',
                'region_code' => 'Caraga',
                'acronym' => 'DOST-CARAGA',
                'status' => 'active',
                'created_at' => '2024-10-03 13:31:34',
                'updated_at' => '2024-10-03 13:31:34',
            ),
            14 =>
            array(
                'id' => 15,
                'name' => 'Ministry of Science and Technology - BARMM',
                'region_code' => 'BARMM',
                'acronym' => 'MOST-BARMM',
                'status' => 'active',
                'created_at' => '2024-10-03 13:32:12',
                'updated_at' => '2024-10-03 13:32:12',
            ),
            15 =>
            array(
                'id' => 16,
                'name' => 'Department of Science and Technology - CAR',
                'region_code' => 'CAR',
                'acronym' => 'DOST-CAR',
                'status' => 'active',
                'created_at' => '2024-10-03 13:32:43',
                'updated_at' => '2024-10-03 13:32:43',
            ),
            16 =>
            array(
                'id' => 17,
                'name' => 'Science Education Institute',
                'region_code' => 'SEI',
                'acronym' => 'DOST-SEI',
                'status' => 'active',
                'created_at' => '2024-10-03 13:33:32',
                'updated_at' => '2024-10-03 13:33:32',
            ),
        ));
    }
}
