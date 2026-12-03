<?php

namespace App\Http\Controllers;

use App\Models\Lga;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;

class LgaController extends Controller
{
    public function __invoke(int $state): JsonResponse
    {
        $key = "lgas:v2:state:{$state}";
        $lgas = Cache::get($key);

        if ($lgas === null) {
            // Uses unique index (state_id, name).
            $lgas = Lga::where('state_id', $state)->orderBy('name')->get(['id', 'name'])->toArray();

            if ($lgas !== []) {
                Cache::put($key, $lgas, now()->addDay());
            }
        }

        return response()->json($lgas);
    }
}