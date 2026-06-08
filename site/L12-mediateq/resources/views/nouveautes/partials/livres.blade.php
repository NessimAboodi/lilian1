{{-- Partial : liste des livres --}}
@if($livres->isNotEmpty())
<h2 class="mt-4">Livres</h2>
<div class="container-fluid px-0">
    @foreach($livres as $livre)
        @php
            $doc = $livre->document;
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
                                <img src="https://via.placeholder.com/120x120?text=Livre" alt="Livre">
                            @endif
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">{{ $doc->titre ?? '—' }}</h5>
                            <p class="card-text text-muted">ISBN : {{ $livre->ISBN ?? '—' }}</p>
                            <p class="card-text">Auteur : {{ $livre->auteur ?? '—' }}</p>
                            <p class="card-text">Collection : {{ $livre->collection ?? '—' }}</p>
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
