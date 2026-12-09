<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Admin - Modifier un événement</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="bg-gray-50 text-gray-900 min-h-screen">

<header class="flex flex-wrap justify-between items-center gap-4 px-4 py-4 bg-white border-b sm:px-8">
    <div class="text-2xl font-bold">
        Admin <span class="text-indigo-600">Event Planner</span>
    </div>
    <nav class="flex flex-wrap items-center gap-4">
        <a href="{{ route('admin.categories.index') }}" class="text-gray-600 hover:text-gray-900">Catégories</a>
        <a href="{{ route('admin.events.index') }}" class="font-semibold border-b-2 border-indigo-600 pb-1">Événements</a>
        <div class="flex items-center space-x-3 border-l pl-6">
            <img src="{{ auth()->user()->avatar ?? 'https://ui-avatars.com/api/?name=Admin' }}" class="w-8 h-8 rounded-full" alt="Profil admin">
            <div class="text-xs">
                <p class="font-bold">{{ auth()->user()->name ?? 'Admin' }}</p>
                <p class="text-gray-400">{{ auth()->user()->email ?? 'admin@example.com' }}</p>
            </div>
        </div>
    </nav>
</header>

<main class="max-w-4xl mx-auto py-12 px-4">

    <div class="flex items-center justify-between mb-6">
        <h1 class="text-3xl font-bold">Modifier un événement</h1>
        <a href="{{ route('admin.events.index') }}" class="text-indigo-600 hover:underline">Retour à la liste</a>
    </div>

    <form action="{{ route('admin.events.update', $event) }}"
          method="POST"
          enctype="multipart/form-data"
          class="space-y-8 bg-white p-8 rounded-2xl shadow">

        @csrf
        @method('PUT')

        @php
            $startValue = old('start_date', $event->start_date ? \Carbon\Carbon::parse($event->start_date)->format('Y-m-d\TH:i') : '');
            $endValue = old('end_date', $event->end_date ? \Carbon\Carbon::parse($event->end_date)->format('Y-m-d\TH:i') : '');
            $isFreeOld = old('is_free', $event->is_free ? '1' : '0');
            $isActiveOld = old('is_active', $event->is_active ? '1' : '0');
        @endphp

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="md:col-span-2">
                <label class="block text-sm font-medium mb-1">Titre de l'événement</label>
                <input name="title" type="text" value="{{ old('title', $event->title) }}" placeholder="Titre" class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-indigo-500">
                @error('title')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-medium mb-1">Catégorie</label>
                <select name="category_id" class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-indigo-500">
                    <option value="">Sélectionner une catégorie</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id', $event->category_id) == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Date de début</label>
                <input type="datetime-local" name="start_date" value="{{ $startValue }}" class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-indigo-500">
                @error('start_date')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Date de fin</label>
                <input type="datetime-local" name="end_date" value="{{ $endValue }}" class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-indigo-500">
                @error('end_date')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Lieu</label>
                <input id="event-place" name="place" type="text" value="{{ old('place', $event->place) }}" class="w-full p-3 border rounded-lg">
                @error('place')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
            </div>

            @include('admin.events._location-picker')

            <div>
                <label class="block text-sm font-medium mb-1">Capacité</label>
                <input name="capacity" type="number" min="1" value="{{ old('capacity', $event->capacity) }}" class="w-full p-3 border rounded-lg">
                @error('capacity')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Tarification</label>
                <select id="event-is-free" name="is_free" class="w-full p-3 border rounded-lg text-indigo-600">
                    <option value="1" {{ $isFreeOld == '1' ? 'selected' : '' }}>Accès gratuit</option>
                    <option value="0" {{ $isFreeOld == '0' ? 'selected' : '' }}>Accès payant</option>
                </select>
                @error('is_free')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Montant (€)</label>
                <input id="event-price" name="price" type="number" step="0.01" value="{{ old('price', $event->price) }}" class="w-full p-3 border rounded-lg {{ $isFreeOld !== '0' ? 'bg-gray-100 cursor-not-allowed' : 'bg-white' }}" {{ $isFreeOld !== '0' ? 'disabled' : '' }}>
                @error('price')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Statut</label>
                <select name="is_active" class="w-full p-3 border rounded-lg text-indigo-600">
                    <option value="1" {{ $isActiveOld == '1' ? 'selected' : '' }}>Actif</option>
                    <option value="0" {{ $isActiveOld == '0' ? 'selected' : '' }}>Archivé</option>
                </select>
                @error('is_active')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
            </div>
        </div>

        <h2 class="text-2xl font-bold text-center pt-6">Description de l'événement</h2>

        <div class="space-y-6">
            <div>
                <label class="block text-sm font-medium mb-1">Image de l'événement</label>
                <div class="w-full h-64 bg-gray-50 rounded-2xl flex flex-col items-center justify-center border-2 border-dashed border-gray-300 overflow-hidden relative">
                    <img id="event-image-preview" src="{{ $event->image ? asset('storage/'.$event->image) : '' }}" class="object-cover w-full h-full {{ $event->image ? '' : 'hidden' }}">
                    <div id="event-image-placeholder" class="flex flex-col items-center justify-center space-y-2 text-gray-400 {{ $event->image ? 'hidden' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 7a4 4 0 014-4h10a4 4 0 014 4v10a4 4 0 01-4 4H7a4 4 0 01-4-4V7z"/>
                        </svg>
                        <label for="event-image" class="cursor-pointer text-sm">Cliquez pour changer l’image</label>
                    </div>
                    <input id="event-image" name="image" type="file" accept="image/*" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                </div>
                @error('image')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Description</label>
                <textarea name="description" rows="6" placeholder="Tapez la description..." class="w-full p-3 border rounded-lg">{{ old('description', $event->description) }}</textarea>
                @error('description')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="flex space-x-4">
            <button type="submit" class="flex-1 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-3 rounded-xl shadow-lg shadow-indigo-200">
                Mettre à jour
            </button>
            <a href="{{ route('admin.events.index') }}" class="flex-1 text-center py-3 rounded-xl border border-gray-200 bg-white hover:bg-gray-50">
                Annuler
            </a>
        </div>

    </form>
</main>

<script>
(function() {
    const isFree = document.getElementById('event-is-free');
    const price = document.getElementById('event-price');

    function togglePrice() {
        if (!isFree || !price) return;
        if (isFree.value === '0') {
            price.disabled = false;
            price.classList.remove('bg-gray-100', 'cursor-not-allowed');
            price.classList.add('bg-white');
        } else {
            price.disabled = true;
            price.classList.add('bg-gray-100', 'cursor-not-allowed');
            price.classList.remove('bg-white');
            price.value = '';
        }
    }

    isFree && isFree.addEventListener('change', togglePrice);
    document.addEventListener('DOMContentLoaded', togglePrice);

    // Image preview
    const imageInput = document.getElementById('event-image');
    const preview = document.getElementById('event-image-preview');
    const placeholder = document.getElementById('event-image-placeholder');

    imageInput && imageInput.addEventListener('change', function(e) {
        const file = e.target.files && e.target.files[0];
        if (!file) {
            if (preview) { preview.classList.add('hidden'); }
            if (placeholder) placeholder.classList.remove('hidden');
            return;
        }
        const reader = new FileReader();
        reader.onload = function(ev) {
            if (preview) { preview.src = ev.target.result; preview.classList.remove('hidden'); }
            if (placeholder) placeholder.classList.add('hidden');
        };
        reader.readAsDataURL(file);
    });
})();
</script>

</body>
</html>
