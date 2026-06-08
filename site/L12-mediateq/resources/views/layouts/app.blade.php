<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Catalogue - Mediateq')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Dans ton layout (layouts/app.blade.php) -->
    <style>
        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            background: #f9f9f9;
            font-family: Arial, sans-serif;
            color: #333;
        }

        main {
            flex: 1;
        }

        .bandeau {
            background-color: white;
        }

        .bandeau a {
            display: block;
        }

        .bandeau img {
            width: 100%;
            display: block;
        }

        footer {
            background-color: #1e293b;
            color: #cbd5e1;
        }

        .card-horizontal {
            display: flex;
            flex: 1 1 auto;
        }

        .img-square-wrapper {
            position: relative;
            width: 200px;
            min-width: 200px;
            min-height: 140px;
            padding: 10px;
        }

        .img-square-wrapper img {
            display: block;
            margin: auto;
            max-height: 140px;
            max-width: 100%;
        }

        div.card {
            background-color: cornsilk;
            box-shadow: 1px 1px 4px #bbb;
        }

        .section {
            margin-top: 10px;
            background-color: white;
            padding: 10px;
        }
    </style>
    <link rel="icon" type="image/x-icon" href="/favicon.ico">
</head>

<body>

    {{-- Bandeau --}}
    <section class="header text-center">
        <div class="bandeau">
            <a href="{{ route('catalogue.index') }}">
                <img src="/bandeau.png" alt="Bandeau de la Mediateq">
            </a>
        </div>
    </section>

    {{-- Navigation --}}
    @include('layouts.navigation')

    {{-- Contenu --}}
    <main class="py-4">
        <div class="container">
            @if (session('status'))
            <div class="alert alert-success mb-3">{{ session('status') }}</div>
            @endif
            @yield('content')
        </div>
    </main>

    {{-- Pied de page --}}
    <footer class="py-4 text-center">
        <div class="container">
            <p class="mb-0">&copy; {{ date('Y') }} Mediateq — Catalogue en ligne</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>