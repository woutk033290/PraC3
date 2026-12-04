<?php

namespace App\Http\Controllers;

use App\Models\School;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InschrijvingController extends Controller
{
    public function opslaan(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',

            'teams' => 'required|array|min:1',
            'teams.*.name' => 'required|string|max:255',
            'teams.*.players_count' => 'required|integer|min:8|max:12',
            'teams.*.age_category' => 'required|string|max:255',
            'teams.*.referee_name' => 'required|string|max:255',
        ]);

        DB::transaction(function () use ($validated) {
            $school = School::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'] ?? null,
            ]);

            foreach ($validated['teams'] as $team) {
                $school->teams()->create([
                    'name' => $team['name'],
                    'players_count' => $team['players_count'],
                    'age_category' => $team['age_category'],
                    'referee_name' => $team['referee_name'],
                    'approved' => false,
                ]);
            }
        });

        return redirect()
            ->route('informatie.contact')
            ->with('success', 'De inschrijving is succesvol verstuurd!');
    }
}
