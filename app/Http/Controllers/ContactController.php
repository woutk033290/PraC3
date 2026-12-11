<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'question' => 'required|string',
        ]);

        Contact::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'question' => $request->question,
        ]);

        return redirect()->back()->with('success', 'Je vraag is verstuurd!');
    }

    public function index()
    {
        $user = request()->user();

        if (!$user || !in_array($user->role, ['admin', 'medewerker'])) {
            abort(403);
        }

        $contacts = Contact::all();

        return view('contact.index', compact('contacts'));
    }

    public function destroy($id)
    {
        $user = request()->user();

        if (!$user || !in_array($user->role, ['admin', 'medewerker'])) {
            abort(403);
        }

        $contact = Contact::findOrFail($id);
        $contact->delete();

        return redirect()->route('contact.index')
            ->with('success', 'Contactbericht verwijderd!');
    }
}
