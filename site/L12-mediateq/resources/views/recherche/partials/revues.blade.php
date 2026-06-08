{{-- Partial : liste des revues --}}
@if($revues->isNotEmpty())
<h2 class="mt-4">Revues</h2>
<div class="container-fluid px-0">
    @foreach($revues as $revue)
        @php
            $parutions = $revue->parutions ?? collect();
            $nbParutions = $parutions->count();
        @endphp
        <div class="row mb-3">
            <div class="col-12">
                <div class="card">
                    <div class="card-horizontal d-flex">
                        <div class="img-square-wrapper">
                            <img src="https://via.placeholder.com/120x120?text=Revue" alt="{{ $revue->titre }}">
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">{{ $revue->titre }}</h5>
                            <p class="card-text text-muted">
                                @if($revue->empruntable === 'oui' || $revue->empruntable === '1' || $revue->empruntable == true)
                                    Cette revue est empruntable.
                                @else
                                    Cette revue n'est pas empruntable.
                                @endif
                            </p>
                            <p class="card-text">Périodicité : {{ $revue->periodicite ?? '—' }}</p>
                        </div>
                    </div>
                    <div class="card-footer text-muted small">
                        @if($nbParutions === 0)
                            Aucun numéro disponible
                        @else
                            {{ $nbParutions }} numéro{{ $nbParutions > 1 ? 's' : '' }} :
                            {{ $parutions->map(fn($p) => 'N°' . $p->numero . ' (' . ($p->dateParution ? $p->dateParution->format('d/m/Y') : '—') . ')')->join(', ') }}
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>
@endif
