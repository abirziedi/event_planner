<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mes messages — Event Planner</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .messages-action-button,
        .messages-action-button:focus {
            color: #fff;
            background-color: #7A39E8;
            border-color: #7A39E8;
        }
        .messages-action-button:hover,
        .messages-action-button:active {
            color: #fff;
            background-color: #682bd0;
            border-color: #682bd0;
        }
        .messages-action-button:focus-visible {
            box-shadow: 0 0 0 .25rem rgba(122, 57, 232, .25);
        }
        summary.messages-action-button { list-style: none; }
        summary.messages-action-button::-webkit-details-marker { display: none; }
        @media (max-width: 575.98px) { main { padding: 1rem !important; } }
    </style>
</head>
<body class="bg-light">
    <header class="bg-white border-bottom py-3">
        @include('admin.partials.navbar-tailwind')
    </header>

    <main class="container py-5">
        <div class="mx-auto" style="max-width: 900px">
            <h1 class="h2 mb-2">Mes messages</h1>
            <p class="text-secondary mb-4">Vos messages, questions sur les événements et réponses de l’administrateur.</p>

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <div class="d-flex flex-column gap-3">
                @forelse($messages as $message)
                    <article class="card border-0 shadow-sm">
                        <div class="card-body p-4">
                            <div class="d-flex flex-column flex-sm-row justify-content-between gap-2">
                                <h2 class="h5 mb-0">
                                    @if($message->type === \App\Models\UserMessage::TYPE_EVENT_QUESTION)
                                        {{ $message->event?->title ?? 'Événement supprimé' }}
                                    @else
                                        {{ $message->subject ?: 'Avis / commentaire' }}
                                    @endif
                                </h2>
                                <time class="small text-secondary">{{ $message->created_at->format('d/m/Y H:i') }}</time>
                            </div>
                            <p class="mt-3 mb-2 fw-semibold">
                                {{ $message->type === \App\Models\UserMessage::TYPE_EVENT_QUESTION ? 'Votre question' : 'Votre message' }}
                            </p>
                            <p class="mb-0 text-break" style="white-space:pre-wrap">{{ $message->message }}</p>

                            @if($message->admin_response)
                                <div class="mt-4 rounded border border-primary-subtle bg-primary-subtle p-3">
                                    <div class="d-flex flex-column flex-sm-row justify-content-between gap-2">
                                        <p class="fw-semibold mb-0">Réponse de l’administrateur</p>
                                        @if($message->responded_at)
                                            <time class="small text-secondary">{{ $message->responded_at->format('d/m/Y H:i') }}</time>
                                        @endif
                                    </div>
                                    <p class="mt-2 mb-0 text-break" style="white-space:pre-wrap">{{ $message->admin_response }}</p>
                                </div>
                            @elseif($message->type === \App\Models\UserMessage::TYPE_EVENT_QUESTION)
                                <p class="mt-4 mb-0 small text-secondary">En attente d’une réponse.</p>
                            @endif

                            <details class="mt-4 border-top pt-3">
                                <summary
                                    class="btn btn-sm messages-action-button"
                                    style="display:inline-flex;align-items:center;color:#fff;background-color:#7A39E8;border:1px solid #7A39E8;"
                                >Modifier mon message</summary>
                                <form class="mt-3" method="POST" action="{{ route('messages.update', $message) }}">
                                    @csrf
                                    @method('PATCH')
                                    @if($message->type === \App\Models\UserMessage::TYPE_FEEDBACK)
                                        <label class="form-label" for="subject-{{ $message->id }}">Sujet</label>
                                        <input class="form-control mb-3" id="subject-{{ $message->id }}" name="subject" maxlength="255" value="{{ $message->subject }}">
                                    @endif
                                    <label class="form-label" for="message-{{ $message->id }}">Message</label>
                                    <textarea class="form-control" id="message-{{ $message->id }}" name="message" rows="3" maxlength="10000" required>{{ $message->message }}</textarea>
                                    @if($errors->has('message'))<p class="small text-danger mt-1">{{ $errors->first('message') }}</p>@endif
                                    <button
                                        class="btn btn-sm messages-action-button mt-2"
                                        style="color:#fff;background-color:#7A39E8;border:1px solid #7A39E8;"
                                        type="submit"
                                    >Enregistrer</button>
                                </form>
                            </details>
                            <form class="mt-3" method="POST" action="{{ route('messages.destroy', $message) }}" onsubmit="return confirm('Supprimer votre message ?');">
                                @csrf
                                @method('DELETE')
                                <button
                                    class="btn btn-sm messages-action-button"
                                    style="color:#fff;background-color:#7A39E8;border:1px solid #7A39E8;"
                                    type="submit"
                                >Supprimer mon message</button>
                            </form>
                        </div>
                    </article>
                @empty
                    <p class="rounded bg-white p-4 text-center text-secondary">Vous n’avez pas encore envoyé de message.</p>
                @endforelse
            </div>

            <div class="mt-4">{{ $messages->links() }}</div>
        </div>
    </main>
</body>
</html>
