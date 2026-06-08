@extends('layouts.app')

@section('title', 'Recherche - Catalogue - Mediateq')

@section('content')
    <h1 class="mb-4">Recherche simple dans le catalogue de la Médiathèque</h1>

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('catalogue.recherche') }}">
                @csrf
                <div class="row g-2 align-items-end">
                    <div class="col-md-2">
                        <label for="searchType" class="form-label">Type</label>
                        <select class="form-select" name="searchType" id="searchType" required>
                            <option value="tout" selected>Tout</option>
                            <option value="livre">Livre</option>
                            <option value="dvd">DVD</option>
                            <option value="revue">Revue</option>
                        </select>
                    </div>
                    <div class="col-md-8">
                        <label for="searchText" class="form-label">Mots-clés</label>
                        <input id="searchText" name="searchText" class="form-control"
                               placeholder="Saisissez les termes de votre recherche." type="text">
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100">Lancer la recherche</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
