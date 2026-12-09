<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Réinitialiser le mot de passe — Event Planner</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="flex min-h-screen items-center justify-center bg-gray-100 p-4">
    <main class="w-full max-w-md rounded-2xl bg-white p-6 shadow-lg sm:p-8">
        <h1 class="text-2xl font-bold text-gray-900">Nouveau mot de passe</h1>
        <form class="mt-6 space-y-4" method="POST" action="{{ route('password.update') }}">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <div>
                <label class="mb-1 block text-sm font-medium" for="email">Adresse e-mail</label>
                <input class="w-full rounded-lg border border-gray-300 p-3" id="email" name="email" type="email" value="{{ old('email', $email) }}" required>
                @error('email')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium" for="password">Nouveau mot de passe</label>
                <input class="w-full rounded-lg border border-gray-300 p-3" id="password" name="password" type="password" required autocomplete="new-password">
                @error('password')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium" for="password_confirmation">Confirmer le mot de passe</label>
                <input class="w-full rounded-lg border border-gray-300 p-3" id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password">
            </div>
            <button class="w-full rounded-lg bg-indigo-600 px-4 py-3 font-semibold text-white hover:bg-indigo-700" type="submit">
                Réinitialiser le mot de passe
            </button>
        </form>
    </main>
</body>
</html>
