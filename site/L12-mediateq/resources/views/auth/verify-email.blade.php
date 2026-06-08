@extends('layouts.app')

@section('title', 'Vérification de l\'email')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-7">
        <div class="card shadow-sm">
            <div class="card-header">Vérification de l'email</div>
            <div class="card-body">
                <p class="text-muted">Merci pour votre inscription ! Avant de commencer, merci de vérifier votre adresse e‑mail en cliquant sur le lien que nous venons de vous envoyer. Si vous n'avez pas reçu l'e‑mail, vous pouvez demander un nouvel envoi.</p>

                @if (session('status') == 'verification-link-sent')
                    <div class="alert alert-success">Un nouveau lien de vérification a été envoyé à votre adresse email.</div>
                @endif

                <div class="d-flex justify-content-between align-items-center mt-3">
                    <form method="POST" action="{{ route('verification.send') }}">
                        @csrf
                        <button type="submit" class="btn btn-primary">Renvoyer l'email de vérification</button>
                    </form>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-outline-secondary">Se déconnecter</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
