<?php

namespace App\Http\Controllers;

use App\Models\Potential;
use App\Models\VillageProfile;

class PotentialController extends Controller
{
    public function index()
    {
        return view('potentials.index', [
            'profile' => VillageProfile::first(),
            'potentials' => Potential::where('is_published', true)->latest()->get(),
        ]);
    }

    public function show(Potential $potential)
    {
        abort_unless($potential->is_published, 404);

        return view('potentials.show', [
            'profile' => VillageProfile::first(),
            'potential' => $potential,
            'others' => Potential::where('is_published', true)
                ->where('id', '!=', $potential->id)
                ->latest()
                ->take(3)
                ->get(),
        ]);
    }
}