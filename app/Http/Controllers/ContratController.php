<?php

namespace App\Http\Controllers;

use App\Models\Contrat;
use App\Models\Employe;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ContratController extends Controller
{
    public function index(Request $request)
    {
        $contrats = Contrat::with('employe')
            ->when($request->societe, fn ($r, $s) => $r->whereHas('employe', fn ($e) => $e->deSociete($s)))
            ->when($request->filtre === 'alerte', fn ($r) => $r->alerte(),
                fn ($r) => $r->where('archive', $request->filtre === 'archive'))
            ->orderByRaw('date_fin is null')->orderBy('date_fin')->paginate(15)->withQueryString();

        return view('contrats.index', compact('contrats'));
    }

    public function create(Request $request)
    {
        $parent = $request->parent ? Contrat::findOrFail($request->parent) : null;

        return view('contrats.form', [
            'contrat' => new Contrat(['employe_id' => $parent?->employe_id, 'type' => $parent?->type]),
            'parent' => $parent,
            'nature' => $parent ? ($request->nature === 'avenant' ? 'avenant' : 'renouvellement') : 'contrat',
            'employes' => Employe::where('statut', '!=', 'archive')->orderBy('matricule')->get(),
        ]);
    }

    public function edit(Contrat $contrat)
    {
        return view('contrats.form', ['contrat' => $contrat, 'parent' => null, 'nature' => $contrat->nature, 'employes' => collect()]);
    }

    public function store(Request $request)
    {
        $data = $this->valider($request);
        $lien = $request->validate([
            'parent_id' => ['nullable', 'exists:contrats,id'],
            'nature' => ['required', 'in:contrat,renouvellement,avenant'],
        ]);
        $parent = empty($lien['parent_id']) ? null : Contrat::findOrFail($lien['parent_id']);
        $data['employe_id'] = $parent?->employe_id
            ?? $request->validate(['employe_id' => ['required', 'exists:employes,id']])['employe_id'];

        DB::transaction(function () use ($data, $lien, $parent) {
            Contrat::create($data + $lien);
            if ($lien['nature'] !== 'avenant') {
                $parent?->update(['archive' => true]);
                Employe::whereKey($data['employe_id'])->update(['type_contrat' => $data['type']]);
            }
        });

        return redirect()->route('contrats.index')->with('succes', 'Contrat enregistré.');
    }

    public function update(Request $request, Contrat $contrat)
    {
        $contrat->update($this->valider($request));

        return redirect()->route('contrats.index')->with('succes', 'Contrat modifié.');
    }

    public function archiver(Contrat $contrat)
    {
        $contrat->update(['archive' => true]);

        return back()->with('succes', 'Contrat archivé.');
    }

    public function fichier(Contrat $contrat)
    {
        abort_unless($contrat->fichier, 404);

        return Storage::disk('local')->download($contrat->fichier);
    }

    private function valider(Request $request): array
    {
        $data = $request->validate([
            'type' => ['required', 'in:CDI,CDD,Essai,Stage'],
            'date_debut' => ['required', 'date'],
            'date_fin' => ['nullable', 'required_unless:type,CDI', 'date', 'after_or_equal:date_debut'],
            'observation' => ['nullable', 'max:255'],
            'fichier' => ['nullable', 'file', 'mimes:pdf,doc,docx,jpg,jpeg,png', 'max:2048'],
        ], ['date_fin.required_unless' => 'La date de fin est obligatoire, sauf pour un CDI.']);

        unset($data['fichier']);
        if ($request->hasFile('fichier')) {
            $data['fichier'] = $request->file('fichier')->store('contrats', 'local');
        }

        return $data;
    }
}
