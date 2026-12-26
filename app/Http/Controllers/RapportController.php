<?php

namespace App\Http\Controllers;

use App\Models\Bulletin;
use App\Models\DemandeConge;
use App\Models\Employe;
use App\Models\Presence;
use App\Services\CalculPresence;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;

class RapportController extends Controller
{
    private const TYPES = [
        'personnel' => 'Liste du personnel', 'presences' => 'Présences du mois', 'absences' => 'Absences',
        'conges' => 'Congés', 'remunerations' => 'Rémunérations du mois', 'embauches' => 'Recrutements (embauches)',
        'departs' => 'Départs', 'formations' => 'Formations', 'statistiques' => 'Statistiques par société',
    ];

    public function index(Request $request)
    {
        $request->validate([
            'type' => ['nullable', 'in:'.implode(',', array_keys(self::TYPES))],
            'du' => ['nullable', 'date_format:Y-m-d'],
            'au' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:du'],
            'mois' => ['nullable', 'date_format:Y-m'],
        ]);
        $aujourdhui = now('Indian/Antananarivo');
        $type = $request->type ?: 'personnel';
        abort_if($type === 'remunerations' && ! $request->user()->can('paie.voir'), 403);

        $du = $request->du ?: $aujourdhui->copy()->startOfYear()->toDateString();
        $au = $request->au ?: $aujourdhui->toDateString();
        $mois = $request->mois ?: $aujourdhui->format('Y-m');
        abort_if(Carbon::parse($du)->diffInDays(Carbon::parse($au)) > 366, 422, 'Période limitée à un an.');

        [$entetes, $lignes] = $this->construire($request, $type, $du, $au, $mois);

        if ($request->export === 'excel') {
            return $this->csv("{$type}-{$aujourdhui->toDateString()}.csv", $entetes, $lignes);
        }

        return view('rapports.index', ['types' => self::TYPES] + compact('type', 'du', 'au', 'mois', 'entetes', 'lignes'));
    }

    private function construire(Request $request, string $type, string $du, string $au, string $mois): array
    {
        $employes = Employe::deSociete($request->societe)->with('poste.departement.societe')->orderBy('matricule')->get();
        $societe = fn ($e) => $e->poste->departement->societe->nom;
        $nom = fn ($e) => trim("{$e->nom} {$e->prenom}");
        $date = fn ($d) => $d ? Carbon::parse($d)->format('d/m/Y') : '';
        $base = fn ($e) => [$e->matricule, $nom($e), $societe($e), $e->poste->departement->nom, $e->poste->intitule];
        $colonnes = ['Matricule', 'Nom', 'Société', 'Département', 'Poste'];

        switch ($type) {
            case 'personnel':
                return [[...$colonnes, 'Catégorie', 'Contrat', 'Embauche'], $employes->where('statut', '!=', 'archive')
                    ->map(fn ($e) => [...$base($e), ucfirst($e->categorie), $e->type_contrat, $date($e->date_embauche)])->values()->all()];

            case 'embauches':
                return [[...$colonnes, 'Embauche', 'Contrat'], $employes
                    ->filter(fn ($e) => $e->date_embauche->toDateString() >= $du && $e->date_embauche->toDateString() <= $au)
                    ->map(fn ($e) => [...$base($e), $date($e->date_embauche), $e->type_contrat])->values()->all()];

            case 'departs':
                return [[...$colonnes, 'Date de départ'], $employes
                    ->filter(fn ($e) => $e->date_depart && substr($e->date_depart, 0, 10) >= $du && substr($e->date_depart, 0, 10) <= $au)
                    ->map(fn ($e) => [...$base($e), $date($e->date_depart)])->values()->all()];

            case 'conges':
                $demandes = DemandeConge::with('employe.poste.departement.societe')
                    ->whereIn('employe_id', $employes->pluck('id'))
                    ->where('date_debut', '<=', $au)->where('date_fin', '>=', $du)->orderBy('date_debut')->get();

                return [['Matricule', 'Nom', 'Société', 'Type', 'Début', 'Fin', 'Jours', 'Statut'], $demandes->map(fn ($d) => [
                    $d->employe->matricule, $nom($d->employe), $societe($d->employe), config("conges.types.{$d->type}"),
                    $date($d->date_debut), $date($d->date_fin), $d->jours, DemandeConge::STATUTS[$d->statut],
                ])->all()];

            case 'absences':
                $calcul = new CalculPresence(config('horaires'));
                $fin = min($au, now('Indian/Antananarivo')->subDay()->toDateString());
                $pointages = Presence::whereBetween('date', [$du, $fin])->get()
                    ->keyBy(fn ($p) => $p->employe_id.'|'.substr($p->date, 0, 10));
                $lignes = [];
                foreach ($employes->where('statut', 'actif') as $e) {
                    $debut = max($du, $e->date_embauche->toDateString());
                    foreach ($debut <= $fin ? CarbonPeriod::create($debut, $fin) : [] as $jour) {
                        $d = $jour->toDateString();
                        $p = $pointages->get("{$e->id}|{$d}");
                        $statut = $calcul->jour($d, $p?->toArray() ?? [])['statut'];
                        if ($calcul->ouvre($d) && str_starts_with($statut, 'Absence')) {
                            $lignes[] = [$e->matricule, $nom($e), $societe($e), $date($d), $statut, $p?->motif];
                        }
                    }
                }

                return [['Matricule', 'Nom', 'Société', 'Date', 'Statut', 'Motif'], $lignes];

            case 'presences':
                [, $lignes] = app(PresenceController::class)->donnees($request);

                return [['Matricule', 'Nom', 'Présent (j)', 'Abs. just.', 'Abs. injust.', 'Retards', 'Min. retard', 'Heures', 'H. sup.'],
                    array_map('array_values', $lignes)];

            case 'remunerations':
                $bulletins = Bulletin::with('employe.poste.departement.societe')->where('mois', $mois)
                    ->whereIn('employe_id', $employes->pluck('id'))->get()->sortBy('employe.matricule');

                return [['Matricule', 'Nom', 'Société', 'Brut', 'CNaPS', 'Santé', 'IRSA', 'Avances', 'Net', 'Charges patronales'],
                    $bulletins->map(fn ($b) => [$b->employe->matricule, $nom($b->employe), $societe($b->employe),
                        ...array_map(fn ($k) => $b->details[$k], ['brut', 'cnaps', 'sante', 'irsa', 'avances', 'net', 'patronal'])])->values()->all()];

            case 'formations':
                $parts = \App\Models\Participation::with('employe.poste.departement.societe', 'session.formation')
                    ->whereIn('employe_id', $employes->pluck('id'))
                    ->whereHas('session', fn ($s) => $s->where('date_debut', '<=', $au)->where('date_fin', '>=', $du))->get();

                return [['Matricule', 'Nom', 'Société', 'Formation', 'Début', 'Présent', 'Note', 'Certificat'], $parts->map(fn ($p) => [
                    $p->employe->matricule, $nom($p->employe), $societe($p->employe), $p->session->formation->titre,
                    $date($p->session->date_debut), $p->present ? 'Oui' : 'Non', $p->note, $p->certificat,
                ])->all()];

            default:
                return [['Société', 'Effectif', 'Salariés', 'Stagiaires', 'Apprentis', 'CDI', 'CDD'],
                    $employes->where('statut', '!=', 'archive')->groupBy($societe)->map(fn ($g, $s) => [$s, $g->count(),
                        $g->where('categorie', 'salarie')->count(), $g->where('categorie', 'stagiaire')->count(),
                        $g->where('categorie', 'apprenti')->count(), $g->where('type_contrat', 'CDI')->count(),
                        $g->where('type_contrat', 'CDD')->count()])->values()->all()];
        }
    }

    private function csv(string $fichier, array $entetes, array $lignes)
    {
        return response()->streamDownload(function () use ($entetes, $lignes) {
            $f = fopen('php://output', 'w');
            fwrite($f, "\xEF\xBB\xBF");
            foreach ([$entetes, ...$lignes] as $ligne) {
                // Empêche Excel d'exécuter une saisie comme une formule
                $ligne = array_map(fn ($v) => is_string($v) && preg_match('/^[=+\-@]/', $v) ? "'".$v : $v, $ligne);
                fputcsv($f, $ligne, ';', '"', '');
            }
            fclose($f);
        }, $fichier);
    }
}
