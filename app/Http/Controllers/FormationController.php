<?php

namespace App\Http\Controllers;

use App\Models\Employe;
use App\Models\Formation;
use App\Models\Participation;
use App\Models\SessionFormation;
use Illuminate\Http\Request;

class FormationController extends Controller
{
    public function index()
    {
        return view('formations.index', ['formations' => Formation::with('sessions.participations')->orderBy('titre')->get()]);
    }

    public function store(Request $request)
    {
        Formation::create($request->validate(['titre' => ['required', 'max:150'], 'formateur' => ['nullable', 'max:150']]));

        return back()->with('succes', 'Formation enregistrée.');
    }

    public function planifier(Request $request, Formation $formation)
    {
        $formation->sessions()->create($request->validate([
            'date_debut' => ['required', 'date'],
            'date_fin' => ['required', 'date', 'after_or_equal:date_debut'],
            'lieu' => ['required', 'max:150'],
        ]));

        return back()->with('succes', 'Session planifiée.');
    }

    public function show(SessionFormation $session)
    {
        return view('formations.session', [
            'session' => $session->load('formation', 'participations.employe'),
            'employes' => Employe::where('statut', 'actif')
                ->whereNotIn('id', $session->participations()->pluck('employe_id'))->orderBy('matricule')->get(),
        ]);
    }

    public function inscrire(Request $request, SessionFormation $session)
    {
        $data = $request->validate(['employe_id' => ['required', 'exists:employes,id']]);
        $session->participations()->firstOrCreate($data);

        return back()->with('succes', 'Employé inscrit.');
    }

    public function suivre(Request $request, Participation $participation)
    {
        $data = $request->validate(['note' => ['nullable', 'integer', 'between:0,20'], 'certificat' => ['nullable', 'max:100']]);
        $data['present'] = $request->boolean('present');
        if (! $data['present'] && ! empty($data['certificat'])) {
            return back()->withErrors('Un certificat exige la présence à la formation.');
        }
        $participation->update($data);

        return back()->with('succes', 'Suivi enregistré.');
    }

    public function desinscrire(Participation $participation)
    {
        $participation->delete();

        return back()->with('succes', 'Inscription annulée.');
    }
}
