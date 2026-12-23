@extends('layouts.app')
@section('titre', 'Tableau de bord')
@section('contenu')
    <p>Connecté en tant que {{ auth()->user()->name }}.</p>
@endsection
