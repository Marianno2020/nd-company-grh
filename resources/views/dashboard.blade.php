@extends('layouts.app')
@section('titre', 'Tableau de bord RH')
@section('contenu')
@if (! $cartes)
    <p>Bienvenue {{ auth()->user()->name }}.</p>
    <a class="btn btn-primary" href="{{ route('conges.index') }}">Voir mes congés</a>
@else
    <form class="d-flex gap-2 mb-3">@include('partials.societe')<button class="btn btn-outline-primary">Filtrer</button></form>
    <div class="row g-3 mb-3">
        @foreach ($cartes as $libelle => $valeur)
            <div class="col-6 col-md-4 col-xl-3"><div class="card card-body h-100"><span class="text-secondary">{{ $libelle }}</span><strong class="fs-4">{{ $valeur }}</strong></div></div>
        @endforeach
    </div>
    <div class="row g-3">
        <div class="col-lg-8"><div class="card card-body"><h2 class="h6">Évolution de l’effectif</h2><canvas id="evolution"></canvas></div></div>
        <div class="col-lg-4"><div class="card card-body"><h2 class="h6">Répartition par société</h2><canvas id="societes"></canvas></div></div>
        <div class="col-12"><div class="card card-body"><h2 class="h6">Répartition par département</h2><canvas id="departements" height="90"></canvas></div></div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script>
        const tracer = (id, type, donnees) => new Chart(document.getElementById(id), {
            type,
            data: { labels: Object.keys(donnees), datasets: [{ label: 'Employés', data: Object.values(donnees),
                backgroundColor: type === 'doughnut' ? ['#06365c', '#0a6fb0', '#12a3c9', '#5cc8dd', '#a9b8c7'] : '#0a6fb0', borderColor: type === 'line' ? '#0a6fb0' : '#fff' }] },
            options: type === 'doughnut' ? {} : { scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }, plugins: { legend: { display: false } } }
        });
        tracer('evolution', 'line', @json($evolution));
        tracer('societes', 'doughnut', @json($parSociete));
        tracer('departements', 'bar', @json($parDepartement));
    </script>
@endif
@endsection
