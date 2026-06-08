@extends('layouts.app')

@section('title', 'Nouveautés - Catalogue - Mediateq')

@section('content')
<h1 class="mb-4">Nouveautés</h1>
<p class="text-muted">Documents et revues acquis ou parus au cours des 300 derniers jours.</p>

@if($livres->isEmpty() && $dvds->isEmpty() && $revues->isEmpty())
<div class="alert alert-info">Aucune nouveauté à afficher pour le moment.</div>
@else
@include('nouveautes.partials.livres')
@include('nouveautes.partials.dvds')
@include('nouveautes.partials.revues')
@endif
@endsection