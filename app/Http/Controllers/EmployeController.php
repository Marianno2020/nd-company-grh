<?php

namespace App\Http\Controllers;

use App\Models\DocumentEmploye;
use App\Models\Employe;
use App\Models\Poste;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class EmployeController extends Controller
{
    public function index(Request $request)
    {
        $employes = Employe::with('poste.departement.societe')
            ->deSociete($request->societe)
            ->when($request->q, fn ($r, $q) => $r->where(fn ($s) => $s->where('matricule', 'like', "%{$q}%")
                ->orWhere('nom', 'like', "%{$q}%")->orWhere('prenom', 'like', "%{$q}%")))
            ->when($request->statut,
                fn ($r, $s) => $r->where('statut', $s),
                fn ($r) => $r->where('statut', '!=', 'archive'))
            ->orderBy('matricule')->paginate(15)->withQueryString();

        return view('employes.index', compact('employes'));
    }

    public function create(Request $request)
    {
        $c = $request->candidat ? \App\Models\Candidat::where('statut', 'retenu')->findOrFail($request->candidat) : null;

        return $this->formulaire(new Employe($c ? ['nom' => $c->nom, 'prenom' => $c->prenom, 'email' => $c->email,
            'telephone' => $c->telephone, 'poste_id' => $c->offre->poste_id] : []));
    }

    public function edit(Employe $employe) { return $this->formulaire($employe); }

    public function show(Employe $employe) { return view('employes.show', compact('employe')); }

    public function store(Request $request)
    {
        $employe = Employe::create($this->valider($request));

        // Recrutement : le candidat devient employé et son CV rejoint le dossier
        if ($request->candidat_id && $c = \App\Models\Candidat::where('statut', 'retenu')->find($request->candidat_id)) {
            $c->update(['statut' => 'embauche']);
            if ($c->cv) {
                $employe->documents()->create(['nom' => 'CV', 'chemin' => $c->cv]);
            }
        }

        return redirect()->route('employes.show', $employe)->with('succes', 'Employé enregistré.');
    }

    public function update(Request $request, Employe $employe)
    {
        $employe->update($this->valider($request, $employe));

        return redirect()->route('employes.show', $employe)->with('succes', 'Fiche mise à jour.');
    }

    public function photo(Employe $employe)
    {
        abort_unless($employe->photo, 404);

        return Storage::disk('local')->response($employe->photo);
    }

    public function ajouterDocument(Request $request, Employe $employe)
    {
        $request->validate([
            'nom' => ['required', 'max:150'],
            'fichier' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png,doc,docx', 'max:2048'],
        ]);

        $employe->documents()->create([
            'nom' => $request->nom,
            'chemin' => $request->file('fichier')->store("documents/{$employe->id}", 'local'),
        ]);

        return back()->with('succes', 'Document ajouté.');
    }

    public function telecharger(DocumentEmploye $document)
    {
        $extension = pathinfo($document->chemin, PATHINFO_EXTENSION);
        $nom = str_replace(['/', '\\'], '-', $document->nom);

        return Storage::disk('local')->download($document->chemin, "{$nom}.{$extension}");
    }

    private function formulaire(Employe $employe)
    {
        return view('employes.form', [
            'employe' => $employe,
            'postes' => Poste::with('departement.societe')->orderBy('intitule')->get(),
        ]);
    }

    private function valider(Request $request, ?Employe $employe = null): array
    {
        $data = $request->validate([
            'matricule' => ['required', 'max:20', Rule::unique('employes')->ignore($employe)],
            'nom' => ['required', 'max:100'],
            'prenom' => ['nullable', 'max:100'],
            'date_naissance' => ['required', 'date', 'before:today'],
            'lieu_naissance' => ['required', 'max:100'],
            'adresse' => ['required', 'max:255'],
            'telephone' => ['nullable', 'max:30'],
            'email' => ['nullable', 'email'],
            'contact_urgence' => ['required', 'max:255'],
            'poste_id' => ['required', 'exists:postes,id'],
            'date_embauche' => ['required', 'date'],
            'type_contrat' => ['required', 'in:CDI,CDD,Essai,Stage'],
            'salaire_base' => ['required', 'integer', 'min:0'],
            'statut' => ['required', 'in:actif,suspendu,archive'],
            'categorie' => ['required', 'in:salarie,stagiaire,apprenti'],
            'type_stage' => ['nullable', 'required_if:categorie,stagiaire', 'in:academique,professionnel,pre_embauche'],
            'photo' => ['nullable', 'image', 'max:2048'],
        ]);

        unset($data['photo']);
        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('photos', 'local');
        }

        return $data;
    }
}
