<?php

namespace App\Http\Controllers;

use App\Models\Tournament;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TournamentController extends Controller
{
    private array $availableGroups = [
        'Gr 3-4',
        'Gr 6',
        'Gr 7-8',
        '1e middelbaar',
    ];

    public function index()
    {
        $tournaments = Tournament::with(['dates', 'groups'])
            ->latest()
            ->get();

        return view('beheer.toernooi-config', compact('tournaments'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'registration_deadline' => ['required', 'date'],
            'groups' => ['required', 'array', 'min:1'],
            'groups.*' => ['required', 'in:' . implode(',', $this->availableGroups)],
            'dates' => ['required', 'array', 'min:1'],
            'dates.*' => ['required', 'date'],
        ]);

        DB::transaction(function () use ($validated) {
            $tournament = Tournament::create([
                'name' => $validated['name'],
                'registration_deadline' => $validated['registration_deadline'],
                'is_open' => true,
            ]);

            foreach (array_unique($validated['groups']) as $group) {
                $tournament->groups()->create([
                    'group_name' => $group,
                ]);
            }

            foreach (array_unique($validated['dates']) as $date) {
                $tournament->dates()->create([
                    'date' => $date,
                ]);
            }
        });

        return redirect()
            ->route('beheer.toernooi-config')
            ->with('success', 'Toernooi succesvol aangemaakt!');
    }

    public function toggle(Tournament $tournament)
    {
        $tournament->update([
            'is_open' => !$tournament->is_open,
        ]);

        return back()->with('success', 'Toernooi status aangepast!');
    }

    public function destroy(Tournament $tournament)
    {
        $tournament->delete();

        return back()->with('success', 'Toernooi verwijderd!');
    }
    
    public function updateDeadline(Request $request, Tournament $tournament)
    {
        $validated = $request->validate([
            'registration_deadline' => ['required', 'date'],
        ]);

        $tournament->update([
            'registration_deadline' => $validated['registration_deadline'],
        ]);

        return back()->with('success', 'Inschrijfdeadline aangepast!');
    }
}
