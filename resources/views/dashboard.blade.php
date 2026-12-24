@extends('layouts.app')
@section('titre', 'Tableau de bord')
@section('contenu')
    <p>Connecté en tant que {{ auth()->user()->name }}.</p>
    @can('employes.voir')
        @php $alertes = \App\Models\Contrat::alerte()->count(); @endphp
        <a href="{{ route('contrats.index', ['filtre' => 'alerte']) }}" @class(['alert d-block', 'alert-warning' => $alertes, 'alert-success' => ! $alertes])>
            Contrats expirés ou à moins de {{ config('contrats.alerte_jours') }} jours de l’échéance : <strong>{{ $alertes }}</strong>
        </a>
    @endcan
@endsection
