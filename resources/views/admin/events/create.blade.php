<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Admin - Créer un événement</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="bg-gray-50 text-gray-900 min-h-screen">

    <header class="px-8 py-6 bg-white border-b">
  @include('admin.partials.navbar-tailwind')
</header>

    <main class="max-w-4xl mx-auto py-12 px-4">
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-3xl font-bold">Créer un événement</h1>
            <a href="{{ route('admin.events.index') ?? '#' }}" class="text-indigo-600 hover:underline">Retour à la liste</a>
        </div>

        <form action="{{ route('admin.events.store') ?? route('events.store') }}" method="POST" enctype="multipart/form-data" class="space-y-8 bg-white p-8 rounded-2xl shadow">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="md:col-span-2">
                    <label for="event-title" class="block text-sm font-medium mb-1">Titre de l'événement</label>
                    <input id="event-title" name="title" type="text" value="{{ old('title') }}" placeholder="Titre" class="w-full p-3 border rounded-lg bg-white focus:ring-2 focus:ring-indigo-500 outline-none" aria-describedby="title-help">
                    @error('title')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
                </div>

                <div class="md:col-span-2">
                    <label for="event-category" class="block text-sm font-medium mb-1">Catégorie</label>

                    @php
                        $cats = $categories ?? [];
                    @endphp

                    <select id="event-category" name="category_id" class="w-full p-3 border rounded-lg bg-white appearance-none focus:ring-2 focus:ring-indigo-500 outline-none">
                        <option value="">Sélectionner une catégorie</option>

                        @if(is_iterable($cats) && count($cats))
                            @foreach($cats as $cat)
                                @php
                                    if (is_array($cat)) {
                                        $catId = $cat['id'] ?? '';
                                        $catLabel = $cat['name'] ?? $cat['title'] ?? '';
                                    } elseif (is_object($cat)) {
                                        $catId = $cat->id ?? '';
                                        $catLabel = $cat->name ?? $cat->title ?? '';
                                    } else {
                                        $catId = (string) $cat;
                                        $catLabel = (string) $cat;
                                    }
                                @endphp

                                <option value="{{ $catId }}" {{ old('category_id') == $catId ? 'selected' : '' }}>
                                    {{ $catLabel ?: '—' }}
                                </option>
                            @endforeach
                        @else
                            <option disabled>Aucune catégorie disponible</option>
                        @endif
                    </select>
                    @error('category_id')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
                </div>

                @php
                    // valeurs defensives pour start/end, is_free et is_active
                    $startValue = old('start_date', '');
                    if (!$startValue && isset($event) && !empty($event->start_date)) {
                        try {
                            $startValue = \Carbon\Carbon::parse($event->start_date)->format('Y-m-d\TH:i');
                        } catch (\Throwable $e) {
                            $startValue = '';
                        }
                    }

                    $endValue = old('end_date', '');
                    if (!$endValue && isset($event) && !empty($event->end_date)) {
                        try {
                            $endValue = \Carbon\Carbon::parse($event->end_date)->format('Y-m-d\TH:i');
                        } catch (\Throwable $e) {
                            $endValue = '';
                        }
                    }

                    $isFreeOld = old('is_free');
                    if ($isFreeOld === null) {
                        $isFreeOld = isset($event) ? ($event->is_free ? '1' : '0') : '1';
                    }

                    $isActiveOld = old('is_active');
                    if ($isActiveOld === null) {
                        $isActiveOld = isset($event) ? ($event->is_active ? '1' : '0') : '1';
                    }
                @endphp

                <div>
                    <label for="event-start-date" class="block text-sm font-medium mb-1">Date de début</label>
                    <input id="event-start-date" name="start_date" type="datetime-local"
                        value="{{ $startValue }}"
                        class="w-full p-3 border rounded-lg bg-white text-gray-700 focus:ring-2 focus:ring-indigo-500 outline-none">
                    @error('start_date')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="event-end-date" class="block text-sm font-medium mb-1">Date de fin</label>
                    <input id="event-end-date" name="end_date" type="datetime-local"
                        value="{{ $endValue }}"
                        class="w-full p-3 border rounded-lg bg-white text-gray-700 focus:ring-2 focus:ring-indigo-500 outline-none">
                    @error('end_date')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="event-place" class="block text-sm font-medium mb-1">Lieu</label>
                    <input id="event-place" name="place" type="text" value="{{ old('place') }}" placeholder="Lieu" class="w-full p-3 border rounded-lg bg-white focus:ring-2 focus:ring-indigo-500 outline-none">
                    @error('place')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
                </div>

                @include('admin.events._location-picker')

                <div>
                    <label for="event-capacity" class="block text-sm font-medium mb-1">Capacité</label>
                    <input id="event-capacity" name="capacity" type="number" value="{{ old('capacity') }}" placeholder="Capacité" class="w-full p-3 border rounded-lg bg-white focus:ring-2 focus:ring-indigo-500 outline-none" min="1">
                    @error('capacity')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="event-is-free" class="block text-sm font-medium mb-1">Tarification</label>
                    <select id="event-is-free" name="is_free" class="w-full p-3 border rounded-lg bg-white appearance-none focus:ring-2 focus:ring-indigo-500 outline-none text-indigo-600">
                        <option value="1" {{ $isFreeOld == '1' ? 'selected' : '' }}>Accès gratuit</option>
                        <option value="0" {{ $isFreeOld == '0' ? 'selected' : '' }}>Accès payant</option>
                    </select>
                    @error('is_free')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="event-price" class="block text-sm font-medium mb-1">Montant (€)</label>
                    <input id="event-price" name="price" type="number" step="0.01" value="{{ old('price') }}" placeholder="Montant" {{ $isFreeOld !== '0' ? 'disabled' : '' }} class="w-full p-3 border rounded-lg {{ $isFreeOld === '0' ? 'bg-white' : 'bg-gray-100 cursor-not-allowed' }} outline-none">
                    @error('price')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
                </div>

                <!-- Nouveau: Statut actif / archivé -->
                <div>
                    <label for="event-is-active" class="block text-sm font-medium mb-1">Statut</label>
                    <select id="event-is-active" name="is_active" class="w-full p-3 border rounded-lg bg-white appearance-none focus:ring-2 focus:ring-indigo-500 outline-none text-indigo-600">
                        <option value="1" {{ $isActiveOld == '1' ? 'selected' : '' }}>Actif</option>
                        <option value="0" {{ $isActiveOld == '0' ? 'selected' : '' }}>Archivé</option>
                    </select>
                    @error('is_active')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
                </div>
            </div>

            <h2 class="text-2xl font-bold text-center pt-6">Description de l'événement</h2>

            <div class="space-y-6">
                <div>
                    <label for="event-image" class="block text-sm font-medium mb-1">Image de l'événement</label>
                    <div class="w-full h-64 bg-gray-50 rounded-2xl flex flex-col items-center justify-center border-2 border-dashed border-gray-300 overflow-hidden relative">
                        <img id="event-image-preview" src="{{ old('image_preview') ?? (isset($event) && !empty($event->image) ? asset('storage/'.$event->image) : '') }}" alt="" class="object-cover w-full h-full {{ old('image_preview') || (isset($event) && !empty($event->image)) ? '' : 'hidden' }}">
                        <div id="event-image-placeholder" class="flex flex-col items-center justify-center space-y-2 text-gray-400 {{ old('image_preview') || (isset($event) && !empty($event->image)) ? 'hidden' : '' }}">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 7a4 4 0 014-4h10a4 4 0 014 4v10a4 4 0 01-4 4H7a4 4 0 01-4-4V7z"/></svg>
                            <label for="event-image" class="cursor-pointer text-sm">Cliquez pour ajouter une image</label>
                            <p class="text-xs">Formats acceptés : jpg, png. Max : selon configuration serveur.</p>
                        </div>
                        <input id="event-image" name="image" type="file" accept="image/*" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" aria-label="Ajouter une image de l'événement">
                    </div>
                    @error('image')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="event-description" class="block text-sm font-medium mb-1">Description</label>
                    <textarea id="event-description" name="description" rows="6" placeholder="Tapez la description..." class="w-full p-3 border rounded-lg bg-white focus:ring-2 focus:ring-indigo-500 outline-none">{{ old('description') }}</textarea>
                    @error('description')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="flex space-x-4">
                <button type="submit" class="flex-1 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-3 rounded-xl transition-all shadow-lg shadow-indigo-200">
                    Créer l'événement
                </button>
                <a href="{{ route('admin.events.index') ?? '#' }}" class="flex-1 text-center py-3 rounded-xl border border-gray-200 bg-white hover:bg-gray-50">Annuler</a>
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
                    if (preview) { preview.src = ''; preview.classList.add('hidden'); }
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