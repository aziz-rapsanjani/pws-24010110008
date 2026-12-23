<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\District;
use Illuminate\Database\Seeder;

class DistrictSeeder extends Seeder
{
    public function run(): void
    {
        $districtsByCity = [
            '19.01' => [
                ['code' => '19.01.01', 'name' => 'Sungailiat'],
                ['code' => '19.01.02', 'name' => 'Belinyu'],
            ],
            '19.03' => [
                ['code' => '19.03.01', 'name' => 'Toboali'],
                ['code' => '19.03.02', 'name' => 'Lepar Pongok'],
            ],
            '19.05' => [
                ['code' => '19.05.01', 'name' => 'Muntok'],
                ['code' => '19.05.02', 'name' => 'Simpang Teritip'],
            ],
            '19.71' => [
                ['code' => '19.71.01', 'name' => 'Bukit Intan'],
                ['code' => '19.71.02', 'name' => 'Taman Sari'],
            ],
        ];

        foreach ($districtsByCity as $cityCode => $districts) {
            $city = City::where('code', $cityCode)->firstOrFail();

            foreach ($districts as $district) {
                District::create([
                    'city_id' => $city->id,
                    'code' => $district['code'],
                    'name' => $district['name'],
                ]);
            }
        }
    }
}