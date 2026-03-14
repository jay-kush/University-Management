<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\carbon;
use App\Models\User;
class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {

        $numberOfUsers = \DB::table('users')->count();
        $numberOfConfigGenerals = \DB::table('config_generals')->count();
        $numberOfCountries = \DB::table('countries')->count();
        $numberOfUniversities = \DB::table('universities')->count();
        $numberOfCourses = \DB::table('courses')->count();


        // user
        if ($numberOfUsers == 0) {

            DB::table('users')->insert([
                'name' => 'PSP Education',
                'email' => 'admin@gmail.com',
                'email_verified_at' => carbon::now(),
                'password' => bcrypt('admin@1234'),
                'created_at' => carbon::now(),
                'updated_at' => carbon::now()
            ]);

        }

        // country
        if ($numberOfCountries == 0) {

            DB::table('countries')->insert([
                [
                    'name' => 'Russia',
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],

                [
                    'name' => 'Georgia',
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'Kazakhstan',
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'Kyrgyzstan',
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'Ukraine',
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'Tajikistan',
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'China',
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
            ]);

        }


        // university
        if ($numberOfUniversities == 0) {

            DB::table('universities')->insert([
                [
                    'name' => 'Altai State Medical University Russia',
                    'country_id' => 1,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],

                [
                    'name' => 'Ulyanovsk State Medical University',
                    'country_id' => 1,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'Kazan Federal University',
                    'country_id' => 1,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'Bashkir State Medical University',
                    'country_id' => 1,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'Kazan State Medical University',
                    'country_id' => 1,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'Crimea Federal University',
                    'country_id' => 1,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'Volgograd State Medical University',
                    'country_id' => 1,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'Kursk State Medical University',
                    'country_id' => 1,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'Omsk State Medical University',
                    'country_id' => 1,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'Orel State Medical University',
                    'country_id' => 1,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'Kuban State Medical University',
                    'country_id' => 1,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'Kabardino Balkarian State Medical University',
                    'country_id' => 1,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'Saint Petersburg Medico-Social Institute',
                    'country_id' => 1,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'Pavlov First Saint Petersburg State Medical University',
                    'country_id' => 1,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'ST. Petersburg State Pediatric Medical University',
                    'country_id' => 1,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => ' Voronezh State Medical University ',
                    'country_id' => 1,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'Ural State Medical University',
                    'country_id' => 1,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'First Moscow State Medical University',
                    'country_id' => 1,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'Far Eastern Federal University',
                    'country_id' => 1,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'Northern State Medical University',
                    'country_id' => 1,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'Petrozavodsk State Medical University',
                    'country_id' => 1,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'Pacific State Medical University',
                    'country_id' => 1,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'Tbilisi Medical Academy',
                    'country_id' => 2,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'European Teaching University',
                    'country_id' => 2,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'Caucasus International University',
                    'country_id' => 2,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'East European University',
                    'country_id' => 2,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'Kazakh National Medical University',
                    'country_id' => 3,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'Astana Medical University',
                    'country_id' => 3,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'Al-Farabi Kazakh National University',
                    'country_id' => 3,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'Semey Medical University',
                    'country_id' => 3,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'South Kazakhstan Medical Academy',
                    'country_id' => 3,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'International Kazakh Turkish University',
                    'country_id' => 3,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'Kyrgyz State Medical Academy',
                    'country_id' => 4,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'Asian Medical University',
                    'country_id' => 4,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'Osh State Medical University',
                    'country_id' => 4,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'Vinnitsa National Medical University',
                    'country_id' => 5,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'Ternopil State Medical University ',
                    'country_id' => 5,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'National Pirogov Memorial Medical University',
                    'country_id' => 5,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'Lugansk State Medical University ',
                    'country_id' => 5,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'Kyiv Medical University ',
                    'country_id' => 5,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'Bukovinian State Medical University',
                    'country_id' => 5,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'Bogomolets National Medical University ',
                    'country_id' => 5,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'Uzhhorod National University',
                    'country_id' => 5,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'Black Sea National University',
                    'country_id' => 5,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'Sumy State Medical University',
                    'country_id' => 5,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'Ivano Frankivsk National Medical University',
                    'country_id' => 5,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'Khatlon State Medical University',
                    'country_id' => 6,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'China Medical University',
                    'country_id' => 7,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'Anhui Medical University',
                    'country_id' => 7,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'Nanjing Medical University',
                    'country_id' => 7,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'Kunming Medical University',
                    'country_id' => 7,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'Jilin University',
                    'country_id' => 7,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'Fujian Medical University',
                    'country_id' => 7,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'Shandong University medical university',
                    'country_id' => 7,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'China Three Gorges University',
                    'country_id' => 7,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'Quingdao University',
                    'country_id' => 7,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'Sichuan Medical University',
                    'country_id' => 7,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'North Sichuan Medical University',
                    'country_id' => 7,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'Guangzhou Medical University',
                    'country_id' => 7,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => "Xi'an Jiaotong University'",
                    'country_id' => 7,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'Ningxia University',
                    'country_id' => 7,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'Wenzhou Medical University',
                    'country_id' => 7,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'Jiangsu Medical University china',
                    'country_id' => 7,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
            ]);

        }

        // country
        if ($numberOfCourses == 0) {

            DB::table('courses')->insert([
                [
                    'name' => 'MBBS',
                    'university_id' => 1,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'MBBS',
                    'university_id' => 2,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'MBBS',
                    'university_id' => 3,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'MBBS',
                    'university_id' => 4,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'MBBS',
                    'university_id' => 5,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'MBBS',
                    'university_id' => 6,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'MBBS',
                    'university_id' => 7,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'MBBS',
                    'university_id' => 8,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'MBBS',
                    'university_id' => 9,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'MBBS',
                    'university_id' => 10,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'MBBS',
                    'university_id' => 11,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'MBBS',
                    'university_id' => 12,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'MBBS',
                    'university_id' => 13,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'MBBS',
                    'university_id' => 14,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'MBBS',
                    'university_id' => 15,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'MBBS',
                    'university_id' => 16,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'MBBS',
                    'university_id' => 17,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'MBBS',
                    'university_id' => 18,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'MBBS',
                    'university_id' => 19,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'MBBS',
                    'university_id' => 20,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'MBBS',
                    'university_id' => 21,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'MBBS',
                    'university_id' => 22,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'MBBS',
                    'university_id' => 23,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'MBBS',
                    'university_id' => 24,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'MBBS',
                    'university_id' => 25,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'MBBS',
                    'university_id' => 26,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'MBBS',
                    'university_id' => 27,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'MBBS',
                    'university_id' => 28,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'MBBS',
                    'university_id' => 29,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'MBBS',
                    'university_id' => 30,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'MBBS',
                    'university_id' => 31,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'MBBS',
                    'university_id' => 32,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'MBBS',
                    'university_id' => 33,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'MBBS',
                    'university_id' => 34,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'MBBS',
                    'university_id' => 35,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'MBBS',
                    'university_id' => 36,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'MBBS',
                    'university_id' => 37,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'MBBS',
                    'university_id' => 38,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'MBBS',
                    'university_id' => 39,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'MBBS',
                    'university_id' => 40,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'MBBS',
                    'university_id' => 41,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'MBBS',
                    'university_id' => 42,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'MBBS',
                    'university_id' => 43,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'MBBS',
                    'university_id' => 44,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'MBBS',
                    'university_id' => 45,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'MBBS',
                    'university_id' => 46,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'MBBS',
                    'university_id' => 47,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'MBBS',
                    'university_id' => 48,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'MBBS',
                    'university_id' => 49,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'MBBS',
                    'university_id' => 50,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'MBBS',
                    'university_id' => 51,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'MBBS',
                    'university_id' => 52,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'MBBS',
                    'university_id' => 53,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'MBBS',
                    'university_id' => 54,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'MBBS',
                    'university_id' => 55,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'MBBS',
                    'university_id' => 56,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'MBBS',
                    'university_id' => 57,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'MBBS',
                    'university_id' => 58,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'MBBS',
                    'university_id' => 59,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'MBBS',
                    'university_id' => 60,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'MBBS',
                    'university_id' => 61,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'MBBS',
                    'university_id' => 62,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'name' => 'MBBS',
                    'university_id' => 63,
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
            ]);

        }

        // ConfigGeneral
        if ($numberOfConfigGenerals == 0) {
            DB::table('config_generals')->insert([
                'site_name' => 'Help Together Group',
                'site_email' => 'info.helptogethergroup@gmail.com',
                'email' => 'info.helptogethergroup@gmail.com',
                'mobile' => '8880008888',
                'address' => '',
                'facebook' => null,
                'instagram' => null,
                'twitter' => null,
                'linkedin' => null,
                'meta_title' => 'Help Together Group',
                'meta_keywords' => 'Help Together Group',
                'meta_description' => 'Help Together Group',
                'topbar_header' => 1,
                'logo' => 'logo.jpg',
                'icon' => 'icon.jpg',
                'created_at' => carbon::now(),
                'updated_at' => carbon::now()
            ]);
        }

    }
}
