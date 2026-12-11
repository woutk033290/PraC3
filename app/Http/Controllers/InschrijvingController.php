<?php

namespace App\Http\Controllers;

use App\Models\Tournament;
use App\Models\School;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class InschrijvingController extends Controller
{
    public function formulier(Request $request)
{
    $toernooien = Tournament::with('groups')
        ->where('is_open', true)
        ->whereDate('registration_deadline', '>=', today())
        ->get();

    $selectedToernooi = $toernooien->firstWhere(
        'id',
        $request->query('tournament_id')
    );

    return view('informatie.inschrijven', compact(
        'toernooien',
        'selectedToernooi'
    ));
}
    

    public function opslaan(Request $request)
    {
        $request->validate([
            'tournament_id' => ['required', 'exists:tournaments,id'],
        ]);

        $tournament = Tournament::with('groups')
            ->where('is_open', true)
            ->whereDate('registration_deadline', '>=', today())
            ->find($request->tournament_id);

        if (!$tournament) {
            return back()
                ->withErrors(['tournament_id' => 'Dit toernooi is niet meer beschikbaar voor inschrijvingen.'])
                ->withInput();
        }

        $groepen = $tournament->groups->pluck('group_name')->all();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],

            'teams' => ['required', 'array', 'min:1'],
            'teams.*.name' => ['required', 'string', 'max:255'],
            'teams.*.players_count' => ['required', 'integer', 'min:8', 'max:12'],
            'teams.*.age_category' => ['required', 'string', Rule::in($groepen)],
            'teams.*.referee_name' => ['required', 'string', 'max:255'],
        ]);

        DB::transaction(function () use ($validated, $tournament) {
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
                    'tournament_id' => $tournament->id,
                ]);
            }
        });

        return redirect()
            ->route('informatie.contact')
            ->with('success', 'De inschrijving is succesvol verstuurd!');
    }
}
