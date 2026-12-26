<?php

namespace App\Http\Controllers;

use App\Models\Candidat;
use App\Models\Offre;
use App\Models\Poste;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class RecrutementController extends Controller
{
    public function index()
    {
        return view('recrutement.index', [
            'offres' => Offre::with('poste.departement.societe')->withCount('candidats')->latest()->get(),
            'postes' => Poste::with('departement.societe')->orderBy('intitule')->get(),
        ]);
    }

    public function store(Request $request)
    {
        Offre::create($request->validate([
            'poste_id' => ['required', 'exists:postes,id'],
            'titre' => ['required', 'max:150'],
            'description' => ['required', 'max:5000'],
            'date_limite' => ['required', 'date', 'after_or_equal:today'],
        ]));

        return back()->with('succes', 'Offre créée. Publiez-la pour la rendre visible.');
    }

    public function publier(Offre $offre)
    {
        $offre->update(['publiee' => ! $offre->publiee]);

        return back();
    }

    public function show(Offre $offre) { return view('recrutement.show', compact('offre')); }

    // Page publique : offres publiées et encore ouvertes
    public function publiques()
    {
        return view('recrutement.publiques', ['offres' => Offre::with('poste.departement.societe')
            ->where('publiee', true)->where('date_limite', '>=', now('Indian/Antananarivo')->toDateString())->get()]);
    }

    public function ajouterCandidat(Request $request, Offre $offre)
    {
        $data = $request->validate([
            'nom' => ['required', 'max:100'],
            'prenom' => ['nullable', 'max:100'],
            'email' => ['nullable', 'email'],
            'telephone' => ['required', 'max:30'],
            'cv' => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:2048'],
        ]);
        if ($request->hasFile('cv')) {
            $data['cv'] = $request->file('cv')->store('cv', 'local');
        }
        $offre->candidats()->create($data);

        return back()->with('succes', 'Candidature enregistrée.');
    }

    public function evaluer(Request $request, Candidat $candidat)
    {
        abort_if($candidat->statut === 'embauche', 403);
        $candidat->update($request->validate([
            'statut' => ['required', 'in:recu,preselectionne,entretien,retenu,rejete'],
            'entretien_le' => ['nullable', 'required_if:statut,entretien', 'date'],
            'note' => ['nullable', 'integer', 'between:0,20'],
            'commentaire' => ['nullable', 'max:2000'],
        ], ['entretien_le.required_if' => 'Indiquez la date de l’entretien.']));

        return back()->with('succes', "Candidature de {$candidat->nom} mise à jour.");
    }

    public function cv(Candidat $candidat)
    {
        abort_unless($candidat->cv, 404);

        return Storage::disk('local')->download($candidat->cv);
    }
}
