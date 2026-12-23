<?php

namespace App\Http\Controllers;

use App\Models\Departement;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DepartementController extends Controller
{
    public function index(Request $request)
    {
        $departements = Departement::with('societe', 'responsable', 'postes')
            ->when($request->societe, fn ($r, $s) => $r->where('societe_id', $s))
            ->when($request->q, fn ($r, $q) => $r->where('nom', 'like', "%{$q}%"))
            ->orderBy('societe_id')->orderBy('nom')->get();

        return view('departements.index', [
            'departements' => $departements,
            'responsables' => User::where('actif', true)->orderBy('name')->get(),
            'edition' => $request->edit ? Departement::find($request->edit) : null,
        ]);
    }

    public function store(Request $request)
    {
        Departement::create($this->valider($request));

        return back()->with('succes', 'Département ajouté.');
    }

    public function update(Request $request, Departement $departement)
    {
        $departement->update($this->valider($request, $departement));

        return redirect()->route('departements.index')->with('succes', 'Département modifié.');
    }

    public function destroy(Departement $departement)
    {
        if ($departement->postes()->exists()) {
            return back()->withErrors('Supprimez ou déplacez d’abord les postes de ce département.');
        }
        $departement->delete();

        return back()->with('succes', 'Département supprimé.');
    }

    private function valider(Request $request, ?Departement $departement = null): array
    {
        return $request->validate([
            'nom' => ['required', 'max:100', Rule::unique('departements')->where('societe_id', $request->societe_id)->ignore($departement)],
            'societe_id' => ['required', 'exists:societes,id'],
            'responsable_id' => ['nullable', 'exists:users,id'],
        ]);
    }
}
