<?php

namespace App\Http\Controllers;

use App\Models\Departement;
use App\Models\Poste;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PosteController extends Controller
{
    public function index(Request $request)
    {
        return view('postes.index', [
            'postes' => Poste::with('departement')
                ->when($request->q, fn ($r, $q) => $r->where('intitule', 'like', "%{$q}%"))
                ->when($request->departement, fn ($r, $d) => $r->where('departement_id', $d))
                ->orderBy('intitule')->paginate(15)->withQueryString(),
            'departements' => Departement::orderBy('nom')->get(),
            'edition' => $request->edit ? Poste::find($request->edit) : null,
        ]);
    }

    public function store(Request $request)
    {
        Poste::create($this->valider($request));

        return back()->with('succes', 'Poste ajouté.');
    }

    public function update(Request $request, Poste $poste)
    {
        $poste->update($this->valider($request, $poste));

        return redirect()->route('postes.index')->with('succes', 'Poste modifié.');
    }

    public function destroy(Poste $poste)
    {
        if (\App\Models\Employe::where('poste_id', $poste->id)->exists()) {
            return back()->withErrors('Des employés occupent ce poste.');
        }
        $poste->delete();

        return back()->with('succes', 'Poste supprimé.');
    }

    private function valider(Request $request, ?Poste $poste = null): array
    {
        return $request->validate([
            'departement_id' => ['required', 'exists:departements,id'],
            'intitule' => ['required', 'max:100', Rule::unique('postes')
                ->where('departement_id', $request->departement_id)->ignore($poste)],
        ]);
    }
}
