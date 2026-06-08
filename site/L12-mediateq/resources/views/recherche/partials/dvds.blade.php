{{-- Partial : liste des dvds --}}
@if($dvds->isNotEmpty())
<h2 class="mt-4">Disques DVD</h2>
<div class="container-fluid px-0">
    @foreach($dvds as $dvd)
        @php
            $doc = $dvd->document;
            $exemplaires = $doc ? $doc->exemplaires : collect();
            $nbExemplaires = $exemplaires->count();
        @endphp
        <div class="row mb-3">
            <div class="col-12">
                <div class="card">
                    <div class="card-horizontal d-flex">
                        <div class="img-square-wrapper">
                            @if($doc && $doc->image)
                                <img src="{{ $doc->image }}" alt="{{ $doc->titre ?? '' }}">
                            @else
                                <img src="https://via.placeholder.com/120x120?text=DVD" alt="DVD">
                            @endif
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">{{ $doc->titre ?? '—' }}</h5>
                            <p class="card-text">{{ $dvd->synopsis ?? '—' }}</p>
                            <p class="card-text">Réalisateur : {{ $dvd->réalisateur ?? '—' }}</p>
                            <p class="card-text">Durée : {{ $dvd->duree ? $dvd->duree . ' min' : '—' }}</p>
                        </div>
                    </div>
                    <div class="card-footer text-muted small">
                        @if($nbExemplaires === 0)
                            Aucun exemplaire
                        @else
                            {{ $nbExemplaires }} exemplaire{{ $nbExemplaires > 1 ? 's' : '' }} —
                            Rayon{{ $nbExemplaires > 1 ? 's' : '' }} :
                            {{ $exemplaires->map(fn($e) => $e->rayon?->libelle ?? '?')->join(', ') }}
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>
@endif
