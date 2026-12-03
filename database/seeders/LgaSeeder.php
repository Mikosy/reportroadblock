<?php

namespace Database\Seeders;

use App\Models\State;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LgaSeeder extends Seeder
{
    public function run(): void
    {
        $path = database_path('data/lgas.csv');
        if (! is_file($path)) {
            $this->command?->warn('database/data/lgas.csv missing. LGAs not seeded.');

            return;
        }

        $stateIds = State::pluck('id', 'code');
        $handle = fopen($path, 'r');
        fgetcsv($handle); // header

        $rows = [];
        $id = 1;
        while (($line = fgetcsv($handle)) !== false) {
            [$code, $name] = $line;
            if (! isset($stateIds[$code])) {
                continue;
            }
            $rows[] = ['id' => $id++, 'state_id' => $stateIds[$code], 'name' => trim($name)];
        }
        fclose($handle);

        foreach (array_chunk($rows, 500) as $chunk) {
            DB::table('lgas')->upsert($chunk, ['id'], ['state_id', 'name']);
        }
    }
}