@extends('layouts.app')

@section('title', 'Inscription Abonnée - Mediateq')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">
        <div class="card shadow">
            <div class="card-body p-4">
                <h2 class="card-title mb-4 text-center">Inscription</h2>

                <form method="POST" action="{{ route('abonnements.store') }}">
                    @csrf

                    <!-- Champ caché pour l'ID de l'utilisateur -->
                    <input type="hidden" name="idUser" value="{{ Auth::user()->id }}">

                    <!-- Champ caché pour le libellé (rempli dynamiquement) -->
                    <input type="hidden" name="libelle" id="libelle" value="{{ old('libelle') }}">

                    <!-- Sélection du type d'abonnement -->
                    <div class="mb-3">
                        <label for="type_abonnement_id" class="form-label">Type d'abonnement</label>
                        <select
                            id="type_abonnement_id"
                            name="type_abonnement_id"
                            class="form-select @error('type_abonnement_id') is-invalid @enderror"
                            required>
                            <option value="" selected disabled>Choisissez un type</option>
                            @foreach(App\Models\TypeAbonnement::all() as $typeAbonnement)
                            <option
                                value="{{ $typeAbonnement->id }}"
                                data-libelle="{{ $typeAbonnement->libelle }}"
                                {{ old('type_abonnement_id') == $typeAbonnement->id ? 'selected' : '' }}>
                                {{ $typeAbonnement->libelle }}
                            </option>
                            @endforeach
                        </select>
                        @error('type_abonnement_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Date de fin d'abonnement -->
                    <div class="mb-3">
                        <label for="dateFin" class="form-label">Date de fin d'abonnement</label>
                        <input
                            id="dateFin"
                            type="date"
                            class="form-control @error('dateFin') is-invalid @enderror"
                            name="dateFin"
                            value="{{ old('dateFin') }}"
                            required>
                        @error('dateFin')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Bouton de soumission -->
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-success">S'inscrire</button>
                    </div>
                </form>

                <!-- Script pour mettre à jour le champ caché "libelle" -->
                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        const select = document.getElementById('type_abonnement_id');
                        const libelleInput = document.getElementById('libelle');

                        if (select && libelleInput) {
                            const updateLibelle = () => {
                                const selectedOption = select.options[select.selectedIndex];
                                libelleInput.value = selectedOption ? selectedOption.dataset.libelle || '' : '';
                            };

                            // Mise à jour au chargement
                            updateLibelle();

                            // Mise à jour au changement
                            select.addEventListener('change', updateLibelle);
                        }
                    });
                </script>
            </div>
        </div>
    </div>
</div>
@endsection