<?php

namespace App\Http\Controllers;

use App\Models\Employe;
use App\Models\Presence;
use App\Services\CalculPresence;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PresenceController extends Controller
{
    private function calcul(): CalculPresence
    {
        return new CalculPresence(config('horaires'));
    }

    private function aujourdhui(): string
    {
        return now('Indian/Antananarivo')->toDateString();
    }

    public function index(Request $request)
    {
        $request->validate(['date' => ['nullable', 'date_format:Y-m-d']]);
        $date = $request->date ?: $this->aujourdhui();

        return view('presences.index', [
            'date' => $date,
            'calcul' => $this->calcul(),
            'employes' => Employe::deSociete($request->societe)->where('statut', 'actif')->where('date_embauche', '<=', $date)->orderBy('matricule')->get(),
            'presences' => Presence::where('date', $date)->get()->keyBy('employe_id'),
        ]);
    }

    public function store(Request $request)
    {
        $regles = [
            'date' => ['required', 'date_format:Y-m-d', 'before_or_equal:'.$this->aujourdhui()],
            'lignes' => ['required', 'array'],
            'lignes.*.motif' => ['nullable', 'max:255'],
            'lignes.*.justifie' => ['nullable', 'boolean'],
        ];
        foreach (Presence::HEURES as $c) {
            $regles["lignes.*.{$c}"] = ['nullable', 'date_format:H:i'];
        }
        $regles['lignes.*.depart_matin'][] = 'exclude_without:lignes.*.arrivee_matin';
        $regles['lignes.*.depart_apres_midi'][] = 'exclude_without:lignes.*.arrivee_apres_midi';
        $request->validate($regles, ['date_format' => 'Heure ou date invalide.']);

        foreach ($request->input('lignes') as $id => $ligne) {
            foreach (['matin', 'apres_midi'] as $s) {
                $a = $ligne["arrivee_{$s}"] ?? null;
                $d = $ligne["depart_{$s}"] ?? null;
                if ($a && $d && $d <= $a) {
                    return back()->withInput()->withErrors('Un départ doit être après l’arrivée.');
                }
            }
        }

        DB::transaction(function () use ($request) {
            foreach ($request->input('lignes') as $id => $ligne) {
                $cle = ['employe_id' => (int) $id, 'date' => $request->date];
                if (! array_filter($ligne)) {
                    Presence::where($cle)->delete();
                    continue;
                }
                $valeurs = ['justifie' => ! empty($ligne['justifie']), 'motif' => $ligne['motif'] ?? null];
                foreach (Presence::HEURES as $c) {
                    $valeurs[$c] = $ligne[$c] ?? null;
                }
                Presence::updateOrCreate($cle, $valeurs);
            }

            DB::table('historique_actions')->insert([
                'user_id' => $request->user()->id,
                'action' => "Pointage du {$request->date}",
                'ip' => $request->ip(),
            ]);
        });

        return back()->with('succes', 'Présences enregistrées.');
    }

    public function rapport(Request $request)
    {
        [$mois, $lignes] = $this->donnees($request);

        return view('presences.rapport', compact('mois', 'lignes'));
    }

    public function exporter(Request $request)
    {
        [$mois, $lignes] = $this->donnees($request);

        return response()->streamDownload(function () use ($lignes) {
            $f = fopen('php://output', 'w');
            fwrite($f, "\xEF\xBB\xBF");
            fputcsv($f, ['Matricule', 'Nom', 'Jours présents', 'Abs. justifiées', 'Abs. injustifiées', 'Retards', 'Min. de retard', 'Heures travaillées', 'Heures sup.'], ';', '"', '');
            foreach ($lignes as $l) {
                fputcsv($f, array_values($l), ';', '"', '');
            }
            fclose($f);
        }, "presences-{$mois}.csv");
    }

    private function donnees(Request $request): array
    {
        $request->validate(['mois' => ['nullable', 'date_format:Y-m']]);
        $mois = $request->mois ?: substr($this->aujourdhui(), 0, 7);
        $debut = Carbon::parse("{$mois}-01");
        $fin = min($debut->copy()->endOfMonth()->toDateString(), $this->aujourdhui());
        $calcul = $this->calcul();
        $presences = Presence::whereBetween('date', [$debut->toDateString(), $fin])->get()->groupBy('employe_id');
        $lignes = [];

        foreach (Employe::deSociete($request->societe)->where('statut', '!=', 'archive')->orderBy('matricule')->get() as $e) {
            $jours = $presences->get($e->id, collect())->keyBy(fn ($p) => substr($p->date, 0, 10));
            $t = ['present' => 0, 'aj' => 0, 'ai' => 0, 'retards' => 0, 'minutes' => 0, 'travail' => 0, 'sup' => 0];
            $depuis = max($debut->toDateString(), $e->date_embauche->toDateString());

            foreach ($depuis <= $fin ? CarbonPeriod::create($depuis, $fin) : [] as $jour) {
                $date = $jour->toDateString();
                $p = $jours->get($date);
                // La journée en cours sans pointage n'est pas encore une absence
                if (! $p && $date === $this->aujourdhui()) {
                    continue;
                }
                $r = $calcul->jour($date, $p?->toArray() ?? []);
                $t['present'] += $r['travail'] > 0 ? 1 : 0;
                $t['aj'] += $r['statut'] === 'Absence justifiée' && $calcul->ouvre($date) ? 1 : 0;
                $t['ai'] += $r['statut'] === 'Absence injustifiée' ? 1 : 0;
                $t['retards'] += $r['retard'] > 0 ? 1 : 0;
                $t['minutes'] += $r['retard'];
                $t['travail'] += $r['travail'];
                $t['sup'] += $r['sup'];
            }

            $t['travail'] = CalculPresence::format($t['travail']);
            $t['sup'] = CalculPresence::format($t['sup']);
            $lignes[] = ['matricule' => $e->matricule, 'nom' => trim("{$e->nom} {$e->prenom}")] + $t;
        }

        return [$mois, $lignes];
    }
}
