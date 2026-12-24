<?php

namespace App\Http\Controllers;

use App\Models\Contrat;
use App\Models\DemandeConge;
use App\Models\Employe;
use App\Models\Presence;
use App\Services\CalculPresence;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        if (! $request->user()->can('employes.voir')) {
            return view('dashboard', ['cartes' => null]);
        }

        $societe = $request->societe;
        $maintenant = now('Indian/Antananarivo');
        $jour = $maintenant->toDateString();
        $debutMois = $maintenant->copy()->startOfMonth()->toDateString();

        $tous = Employe::deSociete($societe)->with('poste.departement.societe')->get();
        $presents = $tous->where('statut', '!=', 'archive');
        $actifs = $tous->where('statut', 'actif')->filter(fn ($e) => $e->date_embauche->toDateString() <= $jour);

        // Absences et retards du jour
        $calcul = new CalculPresence(config('horaires'));
        $pointages = Presence::where('date', $jour)->whereIn('employe_id', $actifs->pluck('id'))->get();
        $ayantPointe = $pointages->filter(fn ($p) => $p->arrivee_matin || $p->arrivee_apres_midi);
        $justifies = $pointages->where('justifie', true)->count();
        $absents = $calcul->ouvre($jour) ? $actifs->count() - $ayantPointe->count() : 0;
        $retards = $pointages->filter(fn ($p) => $calcul->jour($jour, $p->toArray())['retard'] > 0)->count();

        $cartes = [
            'Effectif total' => $presents->count(),
            'Employés actifs' => $actifs->count(),
            'Recrutements du mois' => $tous->filter(fn ($e) => $e->date_embauche->toDateString() >= $debutMois && $e->date_embauche->toDateString() <= $jour)->count(),
            'Départs du mois' => $tous->filter(fn ($e) => $e->date_depart && substr($e->date_depart, 0, 10) >= $debutMois)->count(),
            'Absents ou non pointés' => $absents,
            'dont justifiés' => $justifies,
            'Retards du jour' => $retards,
            'Congés en attente' => DemandeConge::whereIn('employe_id', $tous->pluck('id'))->whereIn('statut', ['attente_chef', 'attente_rh'])->count(),
            'Contrats à échéance' => Contrat::alerte()->whereIn('employe_id', $tous->pluck('id'))->count(),
        ];

        if ($request->user()->can('paie.voir')) {
            $masse = $presents->sum(fn ($e) => $e->categorie === 'stagiaire'
                ? config("paie.stages.{$e->type_stage}", 0) : $e->salaire_base);
            $cartes['Masse salariale de base'] = number_format($masse, 0, ',', ' ').' Ar';
        }

        $parSociete = $presents->countBy(fn ($e) => $e->poste->departement->societe->nom);
        $parDepartement = $presents->countBy(fn ($e) => $e->poste->departement->societe->nom.' : '.$e->poste->departement->nom)->sortDesc();

        $evolution = collect(range(11, 0))->mapWithKeys(function ($i) use ($tous, $maintenant) {
            $mois = $maintenant->copy()->startOfMonth()->subMonths($i);
            $fin = $mois->copy()->endOfMonth()->toDateString();

            return [$mois->format('m/Y') => $tous->filter(fn ($e) => $e->date_embauche->toDateString() <= $fin
                && ($e->statut !== 'archive' || ($e->date_depart && substr($e->date_depart, 0, 10) > $fin)))->count()];
        });

        return view('dashboard', compact('cartes', 'parSociete', 'parDepartement', 'evolution'));
    }
}
