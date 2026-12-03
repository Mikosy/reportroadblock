<?php

namespace Database\Seeders;

use App\Models\State;
use Illuminate\Database\Seeder;

class StateSeeder extends Seeder
{
    public function run(): void
    {
        $states = [
            'Abia' => 'AB', 'Adamawa' => 'AD', 'Akwa Ibom' => 'AK', 'Anambra' => 'AN',
            'Bauchi' => 'BA', 'Bayelsa' => 'BY', 'Benue' => 'BE', 'Borno' => 'BO',
            'Cross River' => 'CR', 'Delta' => 'DE', 'Ebonyi' => 'EB', 'Edo' => 'ED',
            'Ekiti' => 'EK', 'Enugu' => 'EN', 'FCT Abuja' => 'FC', 'Gombe' => 'GO',
            'Imo' => 'IM', 'Jigawa' => 'JI', 'Kaduna' => 'KD', 'Kano' => 'KN',
            'Katsina' => 'KT', 'Kebbi' => 'KE', 'Kogi' => 'KO', 'Kwara' => 'KW',
            'Lagos' => 'LA', 'Nasarawa' => 'NA', 'Niger' => 'NI', 'Ogun' => 'OG',
            'Ondo' => 'ON', 'Osun' => 'OS', 'Oyo' => 'OY', 'Plateau' => 'PL',
            'Rivers' => 'RI', 'Sokoto' => 'SO', 'Taraba' => 'TA', 'Yobe' => 'YO',
            'Zamfara' => 'ZA',
        ];

        $id = 1;
        foreach ($states as $name => $code) {
            State::updateOrCreate(['id' => $id++], ['name' => $name, 'code' => $code]);
        }
    }
}