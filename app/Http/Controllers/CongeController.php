<?php

namespace App\Http\Controllers;

use App\Models\DemandeConge;
use App\Models\Employe;
use App\Models\Presence;
use App\Models\User;
use App\Services\DecompteConges;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CongeController extends Controller
{
    // Le compte et la fiche employé sont reliés par le matricule
    private function fiche(Request $request): ?Employe
    {
        return Employe::where('matricule', $request->user()->matricule)->first();
    }

    public function index(Request $request)
    {
        $employe = $this->fiche($request);

        return view('conges.index', [
            'employe' => $employe,
            'solde' => $employe ? DemandeConge::solde($employe->id, now()->year) : null,
            'demandes' => $employe ? DemandeConge::where('employe_id', $employe->id)->latest()->get() : collect(),
        ]);
    }

    public function store(Request $request)
    {
        $employe = $this->fiche($request);
        abort_unless($employe, 403);

        $data = $request->validate([
            'type' => ['required', 'in:'.implode(',', array_keys(config('conges.types')))],
            'date_debut' => ['required', 'date_format:Y-m-d'],
            'date_fin' => ['required', 'date_format:Y-m-d', 'after_or_equal:date_debut'],
            'motif' => ['nullable', 'max:255'],
        ]);

        if ($data['type'] !== 'maladie' && $data['date_debut'] < now('Indian/Antananarivo')->toDateString()) {
            return back()->withInput()->withErrors('La date de début est déjà passée.');
        }
        if (substr($data['date_debut'], 0, 4) !== substr($data['date_fin'], 0, 4)) {
            return back()->withInput()->withErrors('Faites une demande par année.');
        }

        $data['jours'] = DecompteConges::jours($data['date_debut'], $data['date_fin'], config('conges.decompte'),
            config('horaires.jours_ouvres'), config('horaires.feries'));

        $erreur = DB::transaction(function () use ($employe, $data) {
            Employe::whereKey($employe->id)->lockForUpdate()->first();

            $chevauche = DemandeConge::where('employe_id', $employe->id)
                ->whereNotIn('statut', ['rejetee', 'annulee'])
                ->where('date_debut', '<=', $data['date_fin'])->where('date_fin', '>=', $data['date_debut'])->exists();
            if ($chevauche) {
                return 'Une demande existe déjà sur cette période.';
            }
            if ($data['jours'] < 1) {
                return 'Aucun jour à décompter sur cette période.';
            }
            if ($data['type'] === 'annuel' && $data['jours'] > DemandeConge::solde($employe->id, (int) substr($data['date_debut'], 0, 4))['disponible']) {
                return 'Solde insuffisant.';
            }

            $chef = User::find($employe->poste->departement->responsable_id);
            $etapeChef = $chef && $chef->actif && $chef->matricule !== $employe->matricule && $chef->can('conges.valider_equipe');

            DemandeConge::create($data + ['employe_id' => $employe->id, 'statut' => $etapeChef ? 'attente_chef' : 'attente_rh']);

            return null;
        });

        return $erreur ? back()->withInput()->withErrors($erreur) : back()->with('succes', 'Demande envoyée.');
    }

    public function annuler(Request $request, DemandeConge $demande)
    {
        abort_unless($demande->employe->matricule === $request->user()->matricule
            && in_array($demande->statut, ['attente_chef', 'attente_rh']), 403);
        $demande->update(['statut' => 'annulee']);

        return back()->with('succes', 'Demande annulée.');
    }

    public function validation(Request $request)
    {
        abort_unless($request->user()->canAny(['conges.valider_equipe', 'conges.valider_rh']), 403);

        $demandes = DemandeConge::with('employe.poste.departement')
            ->whereIn('statut', ['attente_chef', 'attente_rh'])->orderBy('date_debut')->get()
            ->filter(fn ($d) => $this->peutDecider($request->user(), $d));

        return view('conges.validation', compact('demandes'));
    }

    public function decider(Request $request, DemandeConge $demande)
    {
        $choix = $request->validate(['decision' => ['required', 'in:valider,rejeter']])['decision'];

        DB::transaction(function () use ($request, $demande, $choix) {
            $d = DemandeConge::lockForUpdate()->findOrFail($demande->id);
            abort_unless($this->peutDecider($request->user(), $d), 403);
            $colonne = $d->statut === 'attente_chef' ? 'chef_id' : 'rh_id';
            $suite = $d->statut === 'attente_chef' ? 'attente_rh' : 'validee';
            $d->update(['statut' => $choix === 'valider' ? $suite : 'rejetee', $colonne => $request->user()->id]);

            if ($d->statut === 'validee') {
                $this->justifier($d);
            }
            DB::table('historique_actions')->insert([
                'user_id' => $request->user()->id,
                'action' => "Congé n°{$d->id} : {$d->statut}",
                'ip' => $request->ip(),
            ]);
        });

        return back()->with('succes', 'Décision enregistrée.');
    }

    public function creerCompte(Employe $employe)
    {
        if (User::where('matricule', $employe->matricule)->exists()) {
            return back()->withErrors('Cet employé a déjà un compte.');
        }
        $email = $employe->email && ! User::where('email', $employe->email)->exists()
            ? $employe->email : Str::lower($employe->matricule).'@ndcompany.mg';
        $mdp = Str::password(12);

        (new User)->forceFill([
            'matricule' => $employe->matricule, 'name' => trim("{$employe->nom} {$employe->prenom}"),
            'email' => $email, 'password' => bcrypt($mdp), 'actif' => true,
            'role_id' => DB::table('roles')->where('code', 'employe')->value('id'),
        ])->save();

        return back()->with('succes', "Compte {$employe->matricule} créé. Mot de passe (affiché une seule fois) : {$mdp}");
    }

    private function peutDecider(User $user, DemandeConge $d): bool
    {
        if ($d->employe->matricule === $user->matricule) {
            return false; // jamais sa propre demande
        }

        return match ($d->statut) {
            'attente_chef' => $user->can('conges.valider_equipe') && $d->employe->poste->departement->responsable_id === $user->id,
            'attente_rh' => $user->can('conges.valider_rh'),
            default => false,
        };
    }

    // Un congé validé ne compte pas comme absence injustifiée
    private function justifier(DemandeConge $d): void
    {
        foreach (CarbonPeriod::create($d->date_debut, $d->date_fin) as $jour) {
            Presence::updateOrCreate(
                ['employe_id' => $d->employe_id, 'date' => $jour->toDateString()],
                ['justifie' => true, 'motif' => config("conges.types.{$d->type}")]
            );
        }
    }
}
