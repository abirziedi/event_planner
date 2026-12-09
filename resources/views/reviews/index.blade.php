<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Avis des utilisateurs — Event Planner</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .review-action-button,
        .review-action-button:focus {
            color: #fff;
            background-color: #7A39E8;
            border-color: #7A39E8;
        }
        .review-action-button:hover,
        .review-action-button:active {
            color: #fff;
            background-color: #682bd0;
            border-color: #682bd0;
        }
        .review-action-button:focus-visible {
            box-shadow: 0 0 0 .25rem rgba(122, 57, 232, .25);
        }
        .review-stars { color: #f59e0b; letter-spacing: .12rem; }
        @media (max-width: 575.98px) { .reviews-page { padding: 1rem !important; } }
    </style>
</head>
<body class="bg-light">
    <header class="bg-white border-bottom py-3">
        @include('admin.partials.navbar-tailwind')
    </header>

    <main class="container reviews-page py-5">
        <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3 mb-4">
            <div>
                <h1 class="h2 mb-1">Avis des utilisateurs</h1>
                <p class="text-secondary mb-0">Commentaires et évaluations de l’application et des événements.</p>
            </div>
            <a class="btn review-action-button" href="{{ route('home') }}#users-feedback">Retour à l’accueil</a>
        </div>

        <div class="row g-3">
            @forelse($reviews as $review)
                <div class="col-12 col-md-6">
                    <article class="card h-100 border-0 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start gap-2">
                                <span class="badge {{ $review->type === \App\Models\UserMessage::TYPE_EVENT_REVIEW ? 'text-bg-primary' : 'text-bg-secondary' }}">
                                    @if($review->type === \App\Models\UserMessage::TYPE_EVENT_REVIEW)
                                        Événement : {{ $review->event?->title ?? 'événement supprimé' }}
                                    @else
                                        Application
                                    @endif
                                </span>
                                <time class="small text-secondary">{{ $review->created_at->format('d/m/Y') }}</time>
                            </div>
                            <div class="review-stars my-3" role="img" aria-label="{{ $review->rating }} sur 5">
                                @for($star = 1; $star <= 5; $star++)
                                    <i class="fa{{ $star <= $review->rating ? 's' : 'r' }} fa-star" aria-hidden="true"></i>
                                @endfor
                            </div>
                            <p class="mb-3 text-break" style="white-space:pre-wrap">{{ $review->message }}</p>
                            <p class="small text-secondary mb-0">{{ $review->user?->name ?? 'Utilisateur' }}</p>
                        </div>
                    </article>
                </div>
            @empty
                <div class="col-12">
                    <p class="rounded bg-white p-4 text-center text-secondary">Aucun avis visible pour le moment.</p>
                </div>
            @endforelse
        </div>

        <div class="mt-4">{{ $reviews->links() }}</div>
    </main>
</body>
</html>
