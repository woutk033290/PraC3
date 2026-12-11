<?php

namespace App\Http\Controllers;

use App\Models\Team;
use App\Models\Tournament;
use Illuminate\Http\Request;

class BeheerInschrijvingController extends Controller
{
    public function index(Request $request)
    {
        $tournaments = Tournament::with('groups')->latest()->get();

        $selectedTournament = $tournaments->firstWhere(
            'id',
            $request->query('tournament')
        );

        if (!$selectedTournament) {
            $selectedTournament = $tournaments->first();
        }

        $selectedGroup = null;
        $teams = collect();
        $selectedTeam = null;

        if ($selectedTournament) {
            $selectedGroup = $selectedTournament->groups->firstWhere(
                'group_name',
                $request->query('group')
            );

            if (!$selectedGroup) {
                $selectedGroup = $selectedTournament->groups->first();
            }

            if ($selectedGroup) {
                $teams = Team::with('school')
                    ->where('approved', false)
                    ->where('age_category', $selectedGroup->group_name)
                    ->get();

                $selectedTeam = $teams->firstWhere(
                    'id',
                    (int) $request->query('team')
                );

                if (!$selectedTeam) {
                    $selectedTeam = $teams->first();
                }
            }
        }

        return view('beheer.inschrijvingen', compact(
            'tournaments',
            'selectedTournament',
            'selectedGroup',
            'teams',
            'selectedTeam'
        ));
    }

    public function accepteren(Request $request, Team $team)
    {
        $validated = $request->validate([
            'tournament_id' => ['required', 'exists:tournaments,id'],
        ]);

        $tournament = Tournament::with('groups')
            ->findOrFail($validated['tournament_id']);

        $groupExists = $tournament->groups->contains(
            'group_name',
            $team->age_category
        );

        if (!$groupExists) {
            return back()->withErrors([
                'team' => 'Deze groep hoort niet bij het gekozen toernooi.',
            ]);
        }

        if ($team->approved) {
            return back()->withErrors([
                'team' => 'Dit team is al geaccepteerd.',
            ]);
        }

        $team->update([
            'approved' => true,
            'tournament_id' => $tournament->id,
        ]);

        return redirect()
            ->route('beheer.inschrijvingen', [
                'tournament' => $tournament->id,
                'group' => $team->age_category,
            ])
            ->with('success', 'Team geaccepteerd en ingedeeld!');
    }

    public function verwijderen(Team $team)
    {
        if ($team->approved) {
            return back()->withErrors([
                'team' => 'Dit team is al geaccepteerd.',
            ]);
        }

        $team->delete();

        return back()->with('success', 'Inschrijving verwijderd!');
    }
}
