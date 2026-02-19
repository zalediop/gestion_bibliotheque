<?php
// app/Http/Controllers/MemberController.php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    // ══ Liste (tout le monde) ══
    public function index(Request $request)
    {
        $query = Member::withCount('activeLoans');

        if ($request->filled('search')) {
            $term = $request->search;
            $query->where(function ($q) use ($term) {
                $q->where('first_name', 'LIKE', "%{$term}%")
                  ->orWhere('last_name', 'LIKE', "%{$term}%")
                  ->orWhere('email', 'LIKE', "%{$term}%")
                  ->orWhere('membership_number', 'LIKE', "%{$term}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $members = $query->latest()->paginate(15);

        return view('members.index', compact('members'));
    }

    // ══ Formulaire création (admin) ══
    public function create()
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Accès réservé aux administrateurs.');
        }

        return view('members.create');
    }

    // ══ Enregistrer (admin) ══
    public function store(Request $request)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Accès réservé aux administrateurs.');
        }

        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name'  => 'required|string|max:255',
            'email'      => 'required|email|unique:members',
            'phone'      => 'nullable|string|max:20',
            'address'    => 'nullable|string',
        ]);

        $validated['membership_number'] = Member::generateMembershipNumber();
        $validated['membership_date']   = now();
        $validated['status']            = 'actif';

        Member::create($validated);

        return redirect()
            ->route('members.index')
            ->with('success', 'Membre ajouté avec succès !');
    }

    // ══ Détail (tout le monde) ══
    public function show(Member $member)
    {
        $member->load(['loans.book', 'activeLoans']);
        return view('members.show', compact('member'));
    }

    // ══ Formulaire modification (admin) ══
    public function edit(Member $member)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Accès réservé aux administrateurs.');
        }

        return view('members.edit', compact('member'));
    }

    // ══ Mettre à jour (admin) ══
    public function update(Request $request, Member $member)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Accès réservé aux administrateurs.');
        }

        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name'  => 'required|string|max:255',
            'email'      => 'required|email|unique:members,email,' . $member->id,
            'phone'      => 'nullable|string|max:20',
            'address'    => 'nullable|string',
            'status'     => 'required|in:actif,inactif,suspendu',
        ]);

        $member->update($validated);

        return redirect()
            ->route('members.show', $member)
            ->with('success', 'Membre mis à jour avec succès !');
    }

    // ══ Supprimer (admin) ══
    public function destroy(Member $member)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Accès réservé aux administrateurs.');
        }

        if ($member->activeLoans()->count() > 0) {
            return back()->with('error', 'Impossible : ce membre a des emprunts en cours.');
        }

        $member->delete();

        return redirect()
            ->route('members.index')
            ->with('success', 'Membre supprimé avec succès !');
    }
}