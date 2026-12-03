<?php

namespace Database\Seeders;

use App\Models\Office;
use App\Models\State;
use Illuminate\Database\Seeder;

class OfficeSeeder extends Seeder
{
    public function run(): void
    {
        foreach (State::select('id', 'name')->get() as $state) {
            Office::firstOrCreate(
                ['state_id' => $state->id, 'lga_id' => null],
                ['name' => "JRB {$state->name} Office"]
            );
        }
    }
}