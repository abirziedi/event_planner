<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Messages des utilisateurs — Event Planner</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media (max-width: 640px) {
            main { padding: 1rem !important; }
            .message-toolbar { align-items: stretch; flex-direction: column; }
        }
    </style>
</head>
<body class="min-h-screen bg-gray-50">
    <header class="bg-white border-b px-4 py-4 sm:px-8 sm:py-6">
        @include('admin.partials.navbar-tailwind')
    </header>

    <main class="mx-auto max-w-6xl p-8">
        <div class="message-toolbar mb-6 flex items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-purple-700">Messages des utilisateurs</h1>
                <p class="mt-1 text-sm text-gray-600">Avis sur la plateforme et questions concernant les événements.</p>
            </div>
            <form method="GET" action="{{ route('admin.messages.index') }}" class="flex items-center gap-2">
                <label class="sr-only" for="message-type">Type de message</label>
                <select id="message-type" name="type" class="rounded-md border border-gray-300 bg-white px-3 py-2">
                    <option value="">Tous les messages</option>
                    <option value="feedback" @selected(request('type') === 'feedback')>Avis / commentaires</option>
                    <option value="event_question" @selected(request('type') === 'event_question')>Questions sur un événement</option>
                </select>
                <button class="rounded-md bg-purple-600 px-4 py-2 text-white" type="submit">Filtrer</button>
            </form>
        </div>

        @if(session('success'))
            <p class="mb-4 rounded-md bg-green-50 p-3 text-sm text-green-700">{{ session('success') }}</p>
        @endif

        <div class="space-y-4">
            @forelse($messages as $message)
                <article class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                    <div class="flex flex-col justify-between gap-2 sm:flex-row sm:items-start">
                        <div>
                            <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $message->type === 'event_question' ? 'bg-blue-100 text-blue-800' : 'bg-purple-100 text-purple-800' }}">
                                {{ $message->type === 'event_question' ? 'Question sur un événement' : 'Avis / commentaire' }}
                            </span>
                            @if($message->subject)
                                <h2 class="mt-3 text-lg font-semibold text-gray-900">{{ $message->subject }}</h2>
                            @endif
                        </div>
                        <time class="text-sm text-gray-500">{{ $message->created_at->format('d/m/Y H:i') }}</time>
                    </div>
                    @if($message->event)
                        <p class="mt-3 text-sm text-gray-600">
                            Événement :
                            <a class="font-medium text-indigo-700 hover:underline" href="{{ route('events.show', $message->event) }}">
                                {{ $message->event->title }}
                            </a>
                        </p>
                    @endif
                    <p class="mt-3 whitespace-pre-wrap break-words text-gray-800">{{ $message->message }}</p>
                    <p class="mt-4 border-t pt-3 text-sm text-gray-500">
                        Envoyé par {{ $message->user?->name ?? 'Compte supprimé' }}
                        @if($message->user) ({{ $message->user->email }}) @endif
                    </p>
                    <form class="mt-3" method="POST" action="{{ route('admin.messages.destroy', $message) }}" onsubmit="return confirm('Supprimer ce message ?');">
                        @csrf
                        @method('DELETE')
                        <button class="rounded-md border border-red-300 px-3 py-2 text-sm text-red-700 hover:bg-red-50" type="submit">
                            Supprimer le message
                        </button>
                    </form>
                    @if($message->type === \App\Models\UserMessage::TYPE_EVENT_QUESTION)
                        @if($message->admin_response)
                            <div class="mt-4 rounded-lg border border-indigo-100 bg-indigo-50 p-4">
                                <p class="text-sm font-semibold text-indigo-900">Réponse de l’administrateur</p>
                                <p class="mt-2 whitespace-pre-wrap break-words text-sm text-gray-800">{{ $message->admin_response }}</p>
                                @if($message->responded_at)
                                    <time class="mt-2 block text-xs text-gray-500">{{ $message->responded_at->format('d/m/Y H:i') }}</time>
                                @endif
                            </div>
                        @endif
                        <form class="mt-4 border-t pt-4" method="POST" action="{{ route('admin.messages.reply', $message) }}">
                            @csrf
                            <label class="mb-2 block text-sm font-medium text-gray-700" for="response-{{ $message->id }}">
                                {{ $message->admin_response ? 'Modifier la réponse' : 'Répondre à l’utilisateur' }}
                            </label>
                            <textarea
                                class="w-full rounded-md border border-gray-300 p-3 text-sm"
                                id="response-{{ $message->id }}"
                                name="admin_response"
                                rows="3"
                                maxlength="10000"
                                required
                            >{{ old('admin_response', $message->admin_response) }}</textarea>
                            @if($errors->has('admin_response'))
                                <p class="mt-1 text-sm text-red-600">{{ $errors->first('admin_response') }}</p>
                            @endif
                            <button class="mt-2 rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700" type="submit">
                                Envoyer la réponse
                            </button>
                        </form>
                    @endif
                </article>
            @empty
                <p class="rounded-xl bg-white p-8 text-center text-gray-500">Aucun message pour le moment.</p>
            @endforelse
        </div>

        <div class="mt-6">{{ $messages->links() }}</div>
    </main>
</body>
</html>
