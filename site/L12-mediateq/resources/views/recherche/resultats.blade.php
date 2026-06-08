@extends('layouts.app')

@section('title', 'Résultats - Catalogue - Mediateq')

@section('content')
    <h1 class="mb-3">{{ $recherche }}</h1>

    {{-- Formulaire de nouvelle recherche --}}
    <div class="card mb-4">
        <div class="card-body">
            <form method="POST" action="{{ route('catalogue.recherche') }}">
                @csrf
                <div class="row g-2 align-items-end">
                    <div class="col-md-2">
                        <select class="form-select" name="searchType" id="searchType">
                            <option value="tout"  {{ $typeDoc === 'tout'  ? 'selected' : '' }}>Tout</option>
                            <option value="livre" {{ $typeDoc === 'livre' ? 'selected' : '' }}>Livre</option>
                            <option value="dvd"   {{ $typeDoc === 'dvd'   ? 'selected' : '' }}>DVD</option>
                            <option value="revue" {{ $typeDoc === 'revue' ? 'selected' : '' }}>Revue</option>
                        </select>
                    </div>
                    <div class="col-md-8">
                        <input name="searchText" class="form-control" value="{{ $texte }}" type="text"
                               placeholder="Saisissez les termes de votre recherche.">
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100">Lancer la recherche</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    @if($livres->isEmpty() && $dvds->isEmpty() && $revues->isEmpty())
        <div class="alert alert-info">Aucun résultat trouvé pour cette recherche.</div>
    @else
        @include('recherche.partials.livres')
        @include('recherche.partials.dvds')
        @include('recherche.partials.revues')
    @endif
@endsection
