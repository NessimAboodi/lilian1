@extends('layouts.app')

@section('title', 'Mon profil')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <h1 class="h3 mb-4">Profil</h1>

            <!-- Affichage des IDs -->
            <div class="d-flex gap-3 mb-3 small text-muted">
                <span><strong>ID Utilisateur :</strong> {{ $user->id }}</span>
                @if($abonnement)
                <span><strong>ID Abonnement :</strong> {{ $abonnement->idAbonnement }}</span>
                @endif
            </div>

            <!-- Section Abonnement (uniquement si l'utilisateur est abonné) -->
            @if($user->est_abonne() && $abonnement)
            <div class="card mb-4 shadow-sm">
                <div class="card-header bg-info text-white">Informations sur l'abonnement</div>
                <div class="card-body">
                    <!-- Détails de l'abonnement -->
                    <div class="mb-3">
                        <h5>Détails de l'abonnement</h5>
                        <ul class="list-unstyled small text-muted">
                            @if($abonnement->typeAbonnement)
                            <li><strong>Libellé :</strong> {{ $abonnement->typeAbonnement->libelle }}</li>
                            @endif
                            <li><strong>Type d'abonnement :</strong> {{ $abonnement->typeAbonnement->libelle ?? 'Non spécifié' }}</li>
                            <li><strong>Date début :</strong> {{ \Carbon\Carbon::parse($abonnement->dateDebut)->format('d/m/Y') }}</li>
                            <li><strong>Date fin :</strong> {{ \Carbon\Carbon::parse($abonnement->dateFin)->format('d/m/Y') }}</li>
                        </ul>
                    </div>

                    <!-- Avertissement si l'abonnement est proche de l'expiration -->
                    @if(\Carbon\Carbon::parse($abonnement->dateFin)->between(now(), now()->addMonth()))
                    <div class="alert alert-warning">
                        <strong>Abonnement proche de l'expiration :</strong>
                        Votre abonnement expire le {{ \Carbon\Carbon::parse($abonnement->dateFin)->format('d/m/Y') }}.
                        <a href="{{ route('become.subscriber') }}" class="btn btn-sm btn-warning ms-2">Renouveler mon abonnement</a>
                    </div>
                    @endif

                    <!-- Formulaire pour la mise à jour du profil (abonné) -->
                    <form method="post" action="{{ route('profile.updateUser') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="nom" class="form-label">Nom</label>
                            <input id="nom" name="nom" type="text" class="form-control @error('nom') is-invalid @enderror"
                                value="{{ old('nom', $user->nom) }}" required autocomplete="nom" autofocus>
                            @error('nom')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="prenom" class="form-label">Prénom</label>
                            <input id="prenom" name="prenom" type="text" class="form-control @error('prenom') is-invalid @enderror"
                                value="{{ old('prenom', $user->prenom) }}" required autocomplete="prenom" autofocus>
                            @error('prenom')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="adresse" class="form-label">Adresse</label>
                            <input id="adresse" name="adresse" type="text" class="form-control @error('adresse') is-invalid @enderror"
                                value="{{ old('adresse', $user->adresse) }}" required autocomplete="adresse" autofocus>
                            @error('adresse')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <button type="submit" class="btn btn-primary">Enregistrer</button>
                            @if (session('status') === 'profile-updated')
                            <span class="text-success small">Modifications enregistrées.</span>
                            @endif
                        </div>
                    </form>
                </div>
            </div>
            @endif

            <!-- Carte d'abonnement perdue -->
            @if($user->carte_perdue != 1 && $user->est_abonne())
            <div class="card mb-4 shadow-sm border-warning">
                <div class="card-header bg-warning text-dark">Carte d'abonnement perdue</div>
                <div class="card-body">
                    <p class="mb-3">Avez-vous perdu votre carte d'abonné ?</p>
                    <button class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#confirmCardLost">
                        Déclarer ma carte comme perdue
                    </button>

                    <!-- Modal -->
                    <div class="modal fade" id="confirmCardLost" tabindex="-1" aria-labelledby="confirmCardLostLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="confirmCardLostLabel">Confirmer la perte de carte</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <form id="declareLostForm" method="post" action="{{ route('card.declare-lost') }}">
                                    @csrf
                                    <div class="modal-body">
                                        <p>Êtes-vous sûr de vouloir déclarer votre carte d'abonnement comme perdue ?</p>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                                        <button type="submit" class="btn btn-warning">Déclarer comme perdue</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endif

            <!-- Carte d'abonnement retrouvée -->
            @if($user->carte_perdue == 1 && $user->est_abonne())
            <div class="card mb-4 shadow-sm border-success">
                <div class="card-header bg-success text-white">Carte d'abonnement retrouvée</div>
                <div class="card-body">
                    <p class="mb-3">Avez-vous retrouvé votre carte d'abonné ?</p>
                    <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#confirmCardFound">
                        Déclarer ma carte comme retrouvée
                    </button>

                    <!-- Modal -->
                    <div class="modal fade" id="confirmCardFound" tabindex="-1" aria-labelledby="confirmCardFoundLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="confirmCardFoundLabel">Confirmer la retrouvaille de carte</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <form id="declareFoundForm" method="post" action="{{ route('card.declare-found') }}">
                                    @csrf
                                    <div class="modal-body">
                                        <p>Êtes-vous sûr de vouloir déclarer votre carte d'abonnement comme retrouvée ?</p>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                                        <button type="submit" class="btn btn-success">Déclarer comme retrouvée</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endif

            <!-- Section pour les non-abonnés -->
            @if(!$user->est_abonne())
            <!-- Informations du profil (non abonné) -->
            <div class="card mb-4 shadow-sm">
                <div class="card-header bg-primary text-white">Informations du profil</div>
                <div class="card-body">
                    <!-- Formulaire pour la mise à jour du profil (non abonné) -->
                    <form method="post" action="{{ route('profile.updateUser') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="nom" class="form-label">Nom</label>
                            <input id="nom" name="nom" type="text" class="form-control @error('nom') is-invalid @enderror"
                                value="{{ old('nom', $user->nom) }}" required autocomplete="nom" autofocus>
                            @error('nom')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="prenom" class="form-label">Prénom</label>
                            <input id="prenom" name="prenom" type="text" class="form-control @error('prenom') is-invalid @enderror"
                                value="{{ old('prenom', $user->prenom) }}" required autocomplete="prenom" autofocus>
                            @error('prenom')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="adresse" class="form-label">Adresse</label>
                            <input id="adresse" name="adresse" type="text" class="form-control @error('adresse') is-invalid @enderror"
                                value="{{ old('adresse', $user->adresse) }}" required autocomplete="adresse" autofocus>
                            @error('adresse')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex align-items-center gap-2">
                            <button type="submit" class="btn btn-primary">Enregistrer</button>
                            @if (session('status') === 'profile-updated')
                            <span class="text-success small">Modifications enregistrées.</span>
                            @endif
                        </div>
                    </form>
                </div>
            </div>

            <!-- Carte d'abonnement (pour les non-abonnés) -->
            <div class="card mb-4 shadow-sm border-0" style="background: linear-gradient(135deg, #0d6efd 0%, #0dcaf0 100%); color: white; border-radius: 16px; overflow: hidden;">
                <div class="card-body p-4 position-relative">
                    <div style="position: absolute; top: -30px; right: -30px; width: 120px; height: 120px; border-radius: 50%; background: rgba(255,255,255,0.08);"></div>
                    <div style="position: absolute; bottom: -20px; right: 60px; width: 80px; height: 80px; border-radius: 50%; background: rgba(255,255,255,0.06);"></div>
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div style="background: rgba(255,255,255,0.2); border-radius: 12px; padding: 10px;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="white" viewBox="0 0 16 16">
                                <path d="M2.866 14.85c-.078.444.36.791.746.593l4.39-2.256 4.389 2.256c.386.198.824-.149.746-.592l-.83-4.73 3.522-3.356c.33-.314.16-.888-.282-.95l-4.898-.696L8.465.792a.513.513 0 0 0-.927 0L5.354 5.12l-4.898.696c-.441.062-.612.636-.283.95l3.523 3.356-.83 4.73zm4.905-2.767-3.686 1.894.694-3.957a.565.565 0 0 0-.163-.505L1.71 6.745l4.052-.576a.525.525 0 0 0 .393-.288L8 2.223l1.847 3.658a.525.525 0 0 0 .393.288l4.052.575-2.906 2.77a.565.565 0 0 0-.163.506l.694 3.957-3.686-1.894a.503.503 0 0 0-.461 0z" />
                            </svg>
                        </div>
                        <div>
                            <h5 class="mb-0 fw-bold" style="font-size: 1.1rem;">Passez à l'abonnement Mediateq</h5>
                            <small style="opacity: 0.85;">Accédez à toutes les fonctionnalités</small>
                        </div>
                    </div>
                    <ul class="list-unstyled mb-4 small" style="opacity: 0.95;">
                        <li class="mb-1">✓ &nbsp;Accès illimité aux documents</li>
                        <li class="mb-1">✓ &nbsp;Emprunts d'exemplaire</li>
                    </ul>
                    <a href="{{ route('become.subscriber') }}" class="btn fw-semibold px-4" style="background: white; color: #0d6efd; border-radius: 10px; border: none;">
                        S'abonner maintenant →
                    </a>
                </div>
            </div>
            @endif

            <!-- Mot de passe -->
            <div class="card mb-4 shadow-sm">
                <div class="card-header bg-secondary text-white">Modifier le mot de passe</div>
                <div class="card-body">
                    <form method="post" action="{{ route('password.update') }}">
                        @csrf
                        @method('put')
                        <div class="mb-3">
                            <label for="update_password_current_password" class="form-label">Mot de passe actuel</label>
                            <input id="update_password_current_password" name="current_password" type="password"
                                class="form-control @if($errors->updatePassword->has('current_password')) is-invalid @endif"
                                autocomplete="current-password">
                            @if($errors->updatePassword->has('current_password'))
                            <div class="invalid-feedback">{{ $errors->updatePassword->first('current_password') }}</div>
                            @endif
                        </div>
                        <div class="mb-3">
                            <label for="update_password_password" class="form-label">Nouveau mot de passe</label>
                            <input id="update_password_password" name="password" type="password"
                                class="form-control @if($errors->updatePassword->has('password')) is-invalid @endif"
                                autocomplete="new-password">
                            @if($errors->updatePassword->has('password'))
                            <div class="invalid-feedback">{{ $errors->updatePassword->first('password') }}</div>
                            @endif
                        </div>
                        <div class="mb-3">
                            <label for="update_password_password_confirmation" class="form-label">Confirmer le mot de passe</label>
                            <input id="update_password_password_confirmation" name="password_confirmation" type="password"
                                class="form-control @if($errors->updatePassword->has('password_confirmation')) is-invalid @endif"
                                autocomplete="new-password">
                            @if($errors->updatePassword->has('password_confirmation'))
                            <div class="invalid-feedback">{{ $errors->updatePassword->first('password_confirmation') }}</div>
                            @endif
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <button type="submit" class="btn btn-secondary">Enregistrer</button>
                            @if (session('status') === 'password-updated')
                            <span class="text-success small">Mot de passe mis à jour.</span>
                            @endif
                        </div>
                    </form>
                </div>
            </div>

            <!-- Suppression du compte -->
            <div class="card mb-4 shadow-sm">
                <div class="card-header bg-danger text-white">Supprimer le compte</div>
                <div class="card-body">
                    <p class="mb-3">Une fois votre compte supprimé, toutes ses ressources et données seront définitivement effacées.</p>
                    <button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#confirmUserDeletion">
                        Supprimer mon compte
                    </button>

                    <!-- Modal -->
                    <div class="modal fade" id="confirmUserDeletion" tabindex="-1" aria-labelledby="confirmUserDeletionLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="confirmUserDeletionLabel">Confirmer la suppression</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <form method="post" action="{{ route('profile.destroy') }}">
                                    @csrf
                                    @method('delete')
                                    <div class="modal-body">
                                        <p>Veuillez entrer votre mot de passe pour confirmer la suppression définitive de votre compte.</p>
                                        <div class="mb-3">
                                            <label for="password" class="form-label">Mot de passe</label>
                                            <input id="password" name="password" type="password"
                                                class="form-control @if($errors->userDeletion->has('password')) is-invalid @endif"
                                                placeholder="Mot de passe">
                                            @if($errors->userDeletion->has('password'))
                                            <div class="invalid-feedback">{{ $errors->userDeletion->first('password') }}</div>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                                        <button type="submit" class="btn btn-danger">Supprimer définitivement</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection