<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mot de passe oublié — Event Planner</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="flex min-h-screen items-center justify-center bg-gray-100 p-4">
    <main class="w-full max-w-md rounded-2xl bg-white p-6 shadow-lg sm:p-8">
        <h1 class="text-2xl font-bold text-gray-900">Mot de passe oublié</h1>
        <p class="mt-2 text-sm text-gray-600">Saisissez votre adresse e-mail pour recevoir un lien de réinitialisation.</p>

        @if(session('status'))
            <div class="mt-4 rounded-lg bg-green-50 p-3 text-sm text-green-700">{{ session('status') }}</div>
        @endif

        <form class="mt-6 space-y-4" method="POST" action="{{ route('password.email') }}">
            @csrf
            <div>
                <label class="mb-1 block text-sm font-medium" for="email">Adresse e-mail</label>
                <input class="w-full rounded-lg border border-gray-300 p-3" id="email" name="email" type="email" value="{{ old('email') }}" required autofocus>
                @error('email')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
            <button class="w-full rounded-lg bg-indigo-600 px-4 py-3 font-semibold text-white hover:bg-indigo-700" type="submit">
                Envoyer le lien
            </button>
        </form>
        <a class="mt-5 inline-block text-sm text-indigo-700 hover:underline" href="{{ route('login') }}">Retour à la connexion</a>
    </main>
</body>
</html>
