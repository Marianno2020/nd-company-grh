<?php

namespace App\Http\Controllers;

use App\Models\Bulletin;
use App\Models\Employe;
use App\Models\Presence;
use App\Services\CalculPaie;
use App\Services\CalculPresence;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaieController extends Controller
{
    public function index(Request $request)
    {
        $request->validate(['mois' => ['nullable', 'date_format:Y-m']]);
        $mois = $request->mois ?: now('Indian/Antananarivo')->format('Y-m');

        return view('paie.index', [
            'mois' => $mois,
            'employes' => Employe::deSociete($request->societe)->where('statut', 'actif')
                ->where('date_embauche', '<=', Carbon::parse("{$mois}-01")->endOfMonth()->toDateString())
                ->orderBy('matricule')->get(),
            'bulletins' => Bulletin::where('mois', $mois)->get()->keyBy('employe_id'),
        ]);
    }

    public function generer(Request $request)
    {
        $request->validate([
            'mois' => ['required', 'date_format:Y-m', 'before_or_equal:'.now('Indian/Antananarivo')->format('Y-m')],
            'lignes' => ['required', 'array'],
            'lignes.*.primes' => ['nullable', 'integer', 'min:0'],
            'lignes.*.avances' => ['nullable', 'integer', 'min:0'],
        ]);
        $calcul = new CalculPaie(config('paie'));

        DB::transaction(function () use ($request, $calcul) {
            foreach ($request->lignes as $id => $ligne) {
                $e = Employe::findOrFail($id);
                $stagiaire = $e->categorie === 'stagiaire';
                $base = $stagiaire ? config("paie.stages.{$e->type_stage}", 0) : $e->salaire_base;

                Bulletin::updateOrCreate(['employe_id' => $e->id, 'mois' => $request->mois], [
                    'details' => $calcul->bulletin((int) $base, (int) ($ligne['primes'] ?? 0),
                        (int) ($ligne['avances'] ?? 0), $this->mouvements($e, $request->mois), ! $stagiaire),
                ]);
            }
            DB::table('historique_actions')->insert([
                'user_id' => $request->user()->id, 'action' => "Paie générée : {$request->mois}", 'ip' => $request->ip(),
            ]);
        });

        return back()->with('succes', 'Bulletins calculés.');
    }

    public function show(Bulletin $bulletin)
    {
        return view('paie.bulletin', compact('bulletin'));
    }

    // Retards, absences et heures supplémentaires du mois, jusqu'à hier
    private function mouvements(Employe $e, string $mois): array
    {
        $calcul = new CalculPresence(config('horaires'));
        $debut = max("{$mois}-01", $e->date_embauche->toDateString());
        $fin = min(Carbon::parse("{$mois}-01")->endOfMonth()->toDateString(),
            now('Indian/Antananarivo')->subDay()->toDateString());
        $presences = Presence::where('employe_id', $e->id)->whereBetween('date', [$debut, $fin])->get()
            ->keyBy(fn ($p) => substr($p->date, 0, 10));
        $m = ['retard' => 0, 'absences' => 0, 'demi' => 0, 'sup' => 0];

        foreach ($debut <= $fin ? CarbonPeriod::create($debut, $fin) : [] as $jour) {
            $p = $presences->get($jour->toDateString());
            $r = $calcul->jour($jour->toDateString(), $p?->toArray() ?? []);
            $m['retard'] += $r['retard'];
            $m['sup'] += $r['sup'];
            $m['absences'] += $r['statut'] === 'Absence injustifiée' ? 1 : 0;
            $m['demi'] += $r['statut'] === 'Journée partielle' && ! $p?->justifie ? 1 : 0;
        }

        return $m;
    }
}
