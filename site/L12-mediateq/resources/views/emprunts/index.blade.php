@extends('layouts.app')

@section('title', 'Mes emprunts')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <h1 class="h3 mb-4">Mes emprunts en cours</h1>

            <!-- Messages de feedback -->
            @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
            @endif
            @if(session('error'))
            <div class="alert alert-danger">
                {!! session('error') !!}
            </div>
            @endif

            <!-- Tableau des emprunts -->
            @if($emprunts->isEmpty())
            <div class="alert alert-info">
                Vous n'avez aucun emprunt en cours.
            </div>
            @else
            <form method="POST" action="{{ route('emprunts.prolonger') }}">
                @csrf
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>
                                    <input type="checkbox" id="selectAll" onchange="toggleSelectAll(this)">
                                </th>
                                <th>Document</th>
                                <th>Exemplaire</th>
                                <th>Date d'emprunt</th>
                                <th>Date de retour</th>
                                <th>Statut</th>
                                <th>Prolongeable</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($emprunts as $emprunt)
                            <tr class="{{ $emprunt->dateFin < now() ? 'table-danger' : '' }}">
                                <td>
                                    <input
                                        type="checkbox"
                                        name="emprunts[]"
                                        value="{{ $emprunt->id }}"
                                        class="emprunt-checkbox"
                                        {{ !$emprunt->peutEtreProlonge() ? 'disabled' : '' }}>
                                </td>
                                <td>{{ $emprunt->exemplaire->document->titre ?? 'Inconnu' }}</td>
                                <td>{{ $emprunt->exemplaire->numero }}</td>
                                <td>{{ \Carbon\Carbon::parse($emprunt->dateDebut)->format('d/m/Y') }}</td>
                                <td>{{ \Carbon\Carbon::parse($emprunt->dateFin)->format('d/m/Y') }}</td>
                                <td>
                                    @if($emprunt->dateFin < now())
                                        <span class="badge bg-danger">En retard</span>
                                        @else
                                        <span class="badge bg-success">À temps</span>
                                        @endif
                                </td>
                                <td>
                                    @if($emprunt->peutEtreProlonge())
                                    <span class="badge bg-primary">Oui</span>
                                    @else
                                    <span class="badge bg-secondary">Non</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="d-flex justify-content-end mt-3">
                    <button type="submit" class="btn btn-primary">Prolonger les emprunts sélectionnés</button>
                </div>
            </form>
            @endif
        </div>
    </div>
</div>

<!-- Script pour sélectionner/désélectionner tous les emprunts -->
<script>
    function toggleSelectAll(checkbox) {
        const empruntsCheckboxes = document.querySelectorAll('.emprunt-checkbox:not([disabled])');
        empruntsCheckboxes.forEach(cb => {
            cb.checked = checkbox.checked;
        });
    }
</script>
@endsection