<?php

namespace App\Http\Controllers;

use App\Models\Employe;
use App\Models\Evaluation;
use Illuminate\Http\Request;

class EvaluationController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        abort_unless($user->canAny(['employes.voir', 'conges.valider_equipe']), 403);
        $visibles = $this->employes($user, $user->can('employes.voir'));

        return view('evaluations.index', [
            'employes' => $this->employes($user, $user->can('employes.gerer')),
            'evaluations' => Evaluation::with('employe', 'evaluateur')->whereIn('employe_id', $visibles->pluck('id'))
                ->latest()->paginate(10),
        ]);
    }

    public function store(Request $request)
    {
        $user = $request->user();
        abort_unless($user->canAny(['employes.gerer', 'conges.valider_equipe']), 403);
        $regles = [
            'employe_id' => ['required', 'integer'],
            'periode' => ['required', 'max:50'],
            'objectifs' => ['required', 'max:3000'],
            'commentaire' => ['nullable', 'max:3000'],
        ];
        foreach (array_keys(config('evaluations.competences')) as $c) {
            $regles["notes.{$c}"] = ['required', 'integer', 'between:1,5'];
        }
        $data = $request->validate($regles);
        abort_unless($this->employes($user, $user->can('employes.gerer'))->contains('id', (int) $data['employe_id']), 403);

        Evaluation::create($data + ['evaluateur_id' => $user->id]);

        return back()->with('succes', 'Évaluation enregistrée.');
    }

    // Tous les employés, ou seulement ceux des départements dont on est responsable. Jamais soi-même.
    private function employes($user, bool $tous)
    {
        return Employe::where('statut', '!=', 'archive')
            ->where('matricule', '!=', (string) $user->matricule)
            ->when(! $tous, fn ($r) => $r->whereHas('poste.departement', fn ($d) => $d->where('responsable_id', $user->id)))
            ->orderBy('matricule')->get();
    }
}
