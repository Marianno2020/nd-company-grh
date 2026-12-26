<?php

namespace App\Http\Controllers;

use App\Models\Employe;
use App\Models\Sanction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class SanctionController extends Controller
{
    public function index(Request $request)
    {
        $this->journal($request, 'Consultation de l’historique disciplinaire');

        return view('sanctions.index', [
            'employes' => Employe::orderBy('matricule')->get(),
            // Jamais son propre dossier
            'sanctions' => Sanction::with('employe')
                ->whereHas('employe', fn ($e) => $e->where('matricule', '!=', (string) $request->user()->matricule))
                ->when($request->employe, fn ($r, $id) => $r->where('employe_id', $id))
                ->orderByDesc('date_fait')->paginate(15)->withQueryString(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'employe_id' => ['required', 'exists:employes,id'],
            'type' => ['required', 'in:'.implode(',', array_keys(config('evaluations.sanctions')))],
            'date_fait' => ['required', 'date', 'before_or_equal:today'],
            'motif' => ['required', 'max:3000'],
            'justificatif' => ['nullable', 'file', 'mimes:pdf,doc,docx,jpg,jpeg,png', 'max:2048'],
        ]);
        abort_if(Employe::findOrFail($data['employe_id'])->matricule === $request->user()->matricule, 403);
        if ($request->hasFile('justificatif')) {
            $data['justificatif'] = $request->file('justificatif')->store('sanctions', 'local');
        }
        Sanction::create($data + ['user_id' => $request->user()->id]);
        $this->journal($request, "Sanction ajoutée pour l’employé n°{$data['employe_id']}");

        return back()->with('succes', 'Enregistré dans l’historique disciplinaire.');
    }

    public function justificatif(Request $request, Sanction $sanction)
    {
        abort_unless($sanction->justificatif, 404);
        abort_if($sanction->employe->matricule === $request->user()->matricule, 403);
        $this->journal($request, "Téléchargement du justificatif n°{$sanction->id}");

        return Storage::disk('local')->download($sanction->justificatif);
    }

    private function journal(Request $request, string $action): void
    {
        DB::table('historique_actions')->insert(['user_id' => $request->user()->id, 'action' => $action, 'ip' => $request->ip()]);
    }
}
