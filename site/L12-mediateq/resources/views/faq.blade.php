@extends('layouts.app')

@section('title', 'FAQ - Catalogue - Mediateq')

@section('content')
    <h1 class="mb-4">FAQ</h1>

    <h2>Comment nous contacter ?</h2>
    <p>Vous pouvez utiliser ce formulaire pour nous poser toute question relative au catalogue ou à votre dossier d'abonné.</p>

    <h2>Comment accéder à mon dossier d'abonné ?</h2>
    <p>Connectez-vous à votre dossier en haut à droite : rentrez votre identifiant (numéro de votre carte) et votre mot de passe.</p>
    <p><strong>Numéro d'abonné :</strong> Entrez le numéro code barres de votre carte lecteur, sans espace.</p>
    <p><strong>Mot de Passe :</strong> Par défaut il est composé de votre date de naissance, suivie des 2 premières lettres de votre nom de famille en majuscules, sans espace, sous la forme : jjmmaaXX. Par la suite, nous vous invitons à le modifier.</p>

    <h2>Comment consulter mes prêts en cours et les prolonger ?</h2>
    <p>Connectez-vous à votre dossier. Cliquez sur votre nom ou sur "Mon dossier", puis «&nbsp;prêts en cours - prolongations&nbsp;».</p>
    <p>Cette page affiche tous <strong>les documents actuellement en votre possession</strong> et leurs dates de retour.</p>
    <p>Vous pouvez prolonger la période de prêt d'un exemplaire en cliquant sur le lien PROLONGER : la date de retour sera portée à 3 semaines après la date de prolongation.</p>

    <h2>Comment rechercher un document dans le catalogue ?</h2>
    <p><strong><u>Vous pouvez faire une recherche simple</u></strong></p>
    <p>La «&nbsp;recherche simple&nbsp;» permet de trouver des documents en fonction de leur type et contenant le mot-clé recherché dans le titre du document.</p>
    <p><strong><u>Vous pouvez également faire une recherche avancée</u></strong></p>
    <p>La <strong>Recherche avancée</strong> vous permet d'effectuer des recherches en combinant mots clés et filtres (type de document, rayon, public…).</p>

    <h2>Comment localiser le document recherché&nbsp;?</h2>
    <p>Dans le descriptif du document vous trouverez la liste des exemplaires avec leur localisation (rayon) et leur état.</p>

    <h2>Comment réserver un document repéré dans le catalogue ?</h2>
    <p>Connectez-vous à votre dossier. Faites une recherche dans le catalogue, puis cliquez sur "Réserver" sur la fiche du document souhaité.</p>
    <p>Seuls les documents déjà empruntés sont réservables. Le nombre de réservations maximal est de 5 par dossier abonné.</p>

    <h2>Comment changer mon mot de passe&nbsp;?</h2>
    <p>Connectez-vous à votre dossier. Une fois connecté vous pouvez modifier votre mot de passe (64 caractères maximum).</p>

    <h2>Comment renouveler mon abonnement en ligne ?</h2>
    <p>Si vous possédez un abonnement permettant l'emprunt à titre personnel, vous pouvez le renouveler en ligne depuis votre dossier d'abonné, à compter d'un mois avant son échéance.</p>

    <h2>Comment s'inscrire en ligne ?</h2>
    <p>Si vous n'avez jamais été abonné à la Médiathèque, ou si votre abonnement est expiré depuis plus d'un an, vous pouvez vous inscrire en ligne. Votre carte d'abonné vous sera ensuite remise à l'accueil ou envoyée à votre domicile.</p>
@endsection
