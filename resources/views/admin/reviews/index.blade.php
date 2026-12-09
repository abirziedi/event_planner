<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Modération des avis — Event Planner</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .review-stars { color: #f59e0b; letter-spacing: .12rem; }
        @media (max-width: 640px) {
            main { padding: 1rem !important; }
            .review-toolbar { align-items: stretch; flex-direction: column; }
            .review-filters { flex-wrap: wrap; }
            .review-filters select, .review-filters button { width: 100%; }
        }
    </style>
</head>
<body class="min-h-screen bg-gray-50">
    <header class="bg-white border-b px-4 py-4 sm:px-8 sm:py-6">
        @include('admin.partials.navbar-tailwind')
    </header>

    <main class="mx-auto max-w-6xl p-8">
        <div class="review-toolbar mb-6 flex items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-purple-700">Avis des utilisateurs</h1>
                <p class="mt-1 text-sm text-gray-600">Masquez les avis indésirables ou supprimez-les.</p>
            </div>
            <form method="GET" action="{{ route('admin.reviews.index') }}" class="review-filters flex items-center gap-2">
                <select name="type" aria-label="Type d’avis" class="rounded-md border border-gray-300 bg-white px-3 py-2">
                    <option value="">Tous les avis</option>
                    <option value="application_review" @selected(request('type') === 'application_review')>Application</option>
                    <option value="event_review" @selected(request('type') === 'event_review')>Événements</option>
                </select>
                <select name="visibility" aria-label="Visibilité" class="rounded-md border border-gray-300 bg-white px-3 py-2">
                    <option value="">Tous les statuts</option>
                    <option value="visible" @selected(request('visibility') === 'visible')>Visibles</option>
                    <option value="hidden" @selected(request('visibility') === 'hidden')>Masqués</option>
                </select>
                <button class="rounded-md bg-purple-600 px-4 py-2 text-white" type="submit">Filtrer</button>
            </form>
        </div>

        @if(session('success'))
            <p class="mb-4 rounded-md bg-green-50 p-3 text-sm text-green-700">{{ session('success') }}</p>
        @endif

        <div class="space-y-4">
            @forelse($reviews as $review)
                <article class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                    <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-start">
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $review->type === \App\Models\UserMessage::TYPE_EVENT_REVIEW ? 'bg-blue-100 text-blue-800' : 'bg-purple-100 text-purple-800' }}">
                                    @if($review->type === \App\Models\UserMessage::TYPE_EVENT_REVIEW)
                                        Événement : {{ $review->event?->title ?? 'événement supprimé' }}
                                    @else
                                        Application
                                    @endif
                                </span>
                                <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $review->is_visible ? 'bg-green-100 text-green-800' : 'bg-gray-200 text-gray-700' }}">
                                    {{ $review->is_visible ? 'Visible' : 'Masqué' }}
                                </span>
                            </div>
                            <div class="review-stars mt-3" role="img" aria-label="{{ $review->rating }} sur 5">
                                @for($star = 1; $star <= 5; $star++)
                                    <span>{{ $star <= $review->rating ? '★' : '☆' }}</span>
                                @endfor
                            </div>
                        </div>
                        <time class="text-sm text-gray-500">{{ $review->created_at->format('d/m/Y H:i') }}</time>
                    </div>
                    <p class="mt-3 whitespace-pre-wrap break-words text-gray-800">{{ $review->message }}</p>
                    <p class="mt-3 text-sm text-gray-500">
                        {{ $review->user?->name ?? 'Compte supprimé' }}
                        @if($review->user) ({{ $review->user->email }}) @endif
                    </p>
                    <div class="mt-4 flex flex-wrap gap-2 border-t pt-4">
                        <form method="POST" action="{{ route('admin.reviews.visibility', $review) }}">
                            @csrf
                            @method('PATCH')
                            <button class="rounded-md border px-3 py-2 text-sm {{ $review->is_visible ? 'border-amber-300 text-amber-800 hover:bg-amber-50' : 'border-green-300 text-green-800 hover:bg-green-50' }}" type="submit">
                                {{ $review->is_visible ? 'Masquer l’avis' : 'Rendre visible' }}
                            </button>
                        </form>
                        <form method="POST" action="{{ route('admin.reviews.destroy', $review) }}" onsubmit="return confirm('Supprimer définitivement cet avis ?');">
                            @csrf
                            @method('DELETE')
                            <button class="rounded-md border border-red-300 px-3 py-2 text-sm text-red-700 hover:bg-red-50" type="submit">Supprimer</button>
                        </form>
                    </div>
                </article>
            @empty
                <p class="rounded-xl bg-white p-8 text-center text-gray-500">Aucun avis trouvé.</p>
            @endforelse
        </div>

        <div class="mt-6">{{ $reviews->links() }}</div>
    </main>
</body>
</html>
