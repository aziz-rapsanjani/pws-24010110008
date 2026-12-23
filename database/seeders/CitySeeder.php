<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\Province;
use Illuminate\Database\Seeder;

class CitySeeder extends Seeder
{
    public function run(): void
    {
        $province = Province::where('code', 'BABEL')->firstOrFail();

        $cities = [
            ['code' => '19.01', 'name' => 'Kabupaten Bangka'],
            ['code' => '19.03', 'name' => 'Kabupaten Bangka Selatan'],
            ['code' => '19.05', 'name' => 'Kabupaten Bangka Barat'],
            ['code' => '19.71', 'name' => 'Kota Pangkal Pinang'],
        ];

        foreach ($cities as $city) {
            City::create([
                'province_id' => $province->id,
                'code' => $city['code'],
                'name' => $city['name'],
            ]);
        }
    }
}