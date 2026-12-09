<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Événements — Event Planner</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <header class="bg-white border-bottom py-3">
        <nav class="container d-flex justify-content-between align-items-center">
            <a class="navbar-brand fw-bold text-decoration-none text-dark" href="{{ route('home') }}">
                Event <span class="text-primary">Planner</span>
            </a>
            <div class="d-flex gap-3">
                @auth
                    <a href="{{ route('registrations.mine') }}">Mes inscriptions</a>
                @else
                    <a href="{{ route('login') }}">Connexion</a>
                @endauth
            </div>
        </nav>
    </header>

    <main class="container py-5">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">
            <div>
                <h1 class="h2 mb-1">Événements</h1>
                <p class="text-secondary mb-0">Recherchez un événement et parcourez le catalogue.</p>
            </div>
            <form method="GET" action="{{ route('events.index') }}" class="row g-2">
                <div class="col-sm">
                    <label class="visually-hidden" for="event-search">Recherche</label>
                    <input id="event-search" class="form-control" type="search" name="search"
                           value="{{ request('search') }}" placeholder="Titre ou description">
                </div>
                <div class="col-sm">
                    <label class="visually-hidden" for="event-category">Catégorie</label>
                    <select id="event-category" class="form-select" name="category">
                        <option value="">Toutes les catégories</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" @selected(request('category') == $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-auto">
                    <button class="btn btn-primary" type="submit">Rechercher</button>
                </div>
                @if(request()->filled('search') || request()->filled('category'))
                    <div class="col-auto">
                        <a class="btn btn-outline-secondary" href="{{ route('events.index') }}">Effacer</a>
                    </div>
                @endif
            </form>
        </div>

        @if($events->isEmpty())
            <div class="bg-white border rounded-3 p-5 text-center" role="status">
                <h2 class="h5">Aucun événement trouvé</h2>
                <p class="text-secondary mb-0">
                    @if(request()->filled('search') || request()->filled('category'))
                        Essayez de modifier votre recherche ou votre filtre.
                    @else
                        Aucun événement actif n'est disponible pour le moment.
                    @endif
                </p>
            </div>
        @else
            <div class="row g-4">
                @foreach($events as $event)
                    <article class="col-md-6 col-lg-4">
                        <div class="card h-100 shadow-sm">
                            @if($event->image)
                                <img class="card-img-top" src="{{ asset('storage/'.$event->image) }}"
                                     alt="{{ $event->title }}" style="height: 200px; object-fit: cover;">
                            @endif
                            <div class="card-body d-flex flex-column">
                                @if($event->category)
                                    <span class="badge text-bg-light align-self-start mb-2">{{ $event->category->name }}</span>
                                @endif
                                <h2 class="h5 card-title">{{ $event->title }}</h2>
                                <p class="card-text text-secondary">{{ \Illuminate\Support\Str::limit($event->description, 150) }}</p>
                                <p class="small text-secondary mb-3">
                                    {{ $event->start_date?->format('d/m/Y H:i') }} · {{ $event->place }}
                                </p>
                                <a class="btn btn-outline-primary mt-auto" href="{{ route('events.show', $event) }}">
                                    Voir le détail
                                </a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="d-flex justify-content-center mt-4">
                {{ $events->links() }}
            </div>
        @endif
    </main>
</body>
</html>