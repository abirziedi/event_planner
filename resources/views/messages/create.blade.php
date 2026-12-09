<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Envoyer un avis — Event Planner</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @media (max-width: 575.98px) {
            .page-content { padding: 1rem !important; }
        }
    </style>
</head>
<body class="bg-light">
    <header class="bg-white border-bottom py-3">
        @include('admin.partials.navbar-tailwind')
    </header>

    <main class="container page-content py-5">
        <section class="mx-auto rounded-4 bg-white p-4 p-md-5 shadow-sm" style="max-width: 760px">
            <h1 class="h3 mb-2">Envoyer un message</h1>
            <p class="text-secondary mb-4">Partagez un avis sur la plateforme avec l’administrateur.</p>

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <form method="POST" action="{{ route('feedback.store') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label" for="subject">Sujet (facultatif)</label>
                    <input class="form-control" id="subject" name="subject" value="{{ old('subject') }}" maxlength="255">
                    @error('subject')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                </div>
                <div class="mb-4">
                    <label class="form-label" for="message">Votre avis ou commentaire</label>
                    <textarea class="form-control" id="message" name="message" rows="6" required>{{ old('message') }}</textarea>
                    @error('message')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                </div>
                <div class="d-flex flex-column flex-sm-row gap-2">
                    <button class="btn btn-primary" type="submit">Envoyer à l’administrateur</button>
                    <a class="btn btn-outline-secondary" href="{{ route('home') }}">Retour à l’accueil</a>
                </div>
            </form>
        </section>
    </main>
</body>
</html>
