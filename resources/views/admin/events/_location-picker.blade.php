@php
    $latitude = old('latitude', isset($event) ? $event->latitude : '');
    $longitude = old('longitude', isset($event) ? $event->longitude : '');
@endphp

<div class="md:col-span-2 rounded-xl border border-gray-200 p-4">
    <label class="mb-2 block text-sm font-medium">Emplacement sur la carte</label>
    <p class="mb-3 text-sm text-gray-600">Recherchez un lieu ou cliquez sur la carte pour choisir son emplacement précis.</p>

    <input id="event-latitude" name="latitude" type="hidden" value="{{ $latitude }}">
    <input id="event-longitude" name="longitude" type="hidden" value="{{ $longitude }}">

    <div class="mb-3 flex flex-col gap-2 sm:flex-row">
        <label class="sr-only" for="event-location-search">Rechercher un lieu</label>
        <input
            id="event-location-search"
            type="search"
            class="w-full rounded-lg border border-gray-300 p-3"
            placeholder="Ex. : théâtre, amphithéâtre ou adresse"
            autocomplete="off"
        >
        <button id="event-location-search-button" type="button" class="rounded-lg bg-indigo-600 px-4 py-2 font-semibold text-white hover:bg-indigo-700">
            Rechercher
        </button>
    </div>

    <div
        id="event-location-map"
        class="w-full rounded-lg border border-gray-200"
        style="height: 360px"
        data-latitude="{{ $latitude }}"
        data-longitude="{{ $longitude }}"
        aria-label="Carte pour choisir l’emplacement de l’événement"
    ></div>
    <p id="event-location-status" class="mt-2 text-sm text-gray-600" aria-live="polite">
        Recherchez un lieu ou sélectionnez un point sur la carte.
    </p>
    <p class="mt-1 text-xs text-gray-500">
        Carte © <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener noreferrer">OpenStreetMap</a>.
    </p>

    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        (function () {
            const mapElement = document.getElementById('event-location-map');
            const status = document.getElementById('event-location-status');
            const placeInput = document.getElementById('event-place');
            const latitudeInput = document.getElementById('event-latitude');
            const longitudeInput = document.getElementById('event-longitude');
            const searchInput = document.getElementById('event-location-search');
            const searchButton = document.getElementById('event-location-search-button');

            if (!mapElement || !status || !placeInput || !latitudeInput || !longitudeInput || !searchInput || !searchButton) {
                return;
            }

            if (!window.L) {
                status.textContent = 'La carte ne peut pas être chargée. Vérifiez votre connexion Internet et rechargez la page.';
                return;
            }

            const hasCoordinates = mapElement.dataset.latitude !== '' && mapElement.dataset.longitude !== '';
            const initialPosition = hasCoordinates
                ? [Number(mapElement.dataset.latitude), Number(mapElement.dataset.longitude)]
                : [20, 0];
            const map = L.map(mapElement).setView(initialPosition, hasCoordinates ? 16 : 2);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
            }).addTo(map);

            let marker = hasCoordinates ? L.marker(initialPosition, { draggable: true }).addTo(map) : null;

            function savePosition(position) {
                const lat = position.lat;
                const lng = position.lng;
                latitudeInput.value = lat.toFixed(7);
                longitudeInput.value = lng.toFixed(7);

                if (!marker) {
                    marker = L.marker(position, { draggable: true }).addTo(map);
                    marker.on('dragend', function (event) {
                        savePosition(event.target.getLatLng());
                    });
                } else {
                    marker.setLatLng(position);
                }

                status.textContent = 'Coordonnées sélectionnées. Vérifiez ou saisissez le nom du lieu dans le champ « Lieu ».';
            }

            if (marker) {
                marker.on('dragend', function (event) {
                    savePosition(event.target.getLatLng());
                });
            }

            map.on('click', function (event) {
                savePosition(event.latlng);
            });

            async function searchPlace() {
                const query = searchInput.value.trim();
                if (!query) {
                    status.textContent = 'Saisissez un nom de lieu ou une adresse à rechercher.';
                    searchInput.focus();
                    return;
                }

                searchButton.disabled = true;
                status.textContent = 'Recherche du lieu…';

                try {
                    const url = new URL('https://nominatim.openstreetmap.org/search');
                    url.searchParams.set('format', 'jsonv2');
                    url.searchParams.set('limit', '1');
                    url.searchParams.set('q', query);

                    const response = await fetch(url.toString(), {
                        headers: { Accept: 'application/json' },
                    });

                    if (!response.ok) {
                        throw new Error('Le service de recherche est momentanément indisponible.');
                    }

                    const results = await response.json();
                    if (!results.length) {
                        status.textContent = 'Aucun lieu trouvé. Essayez une autre adresse ou cliquez directement sur la carte.';
                        return;
                    }

                    const result = results[0];
                    const position = {
                        lat: Number(result.lat),
                        lng: Number(result.lon),
                    };

                    placeInput.value = result.display_name;
                    map.setView([position.lat, position.lng], 17);
                    savePosition(position);
                    status.textContent = 'Lieu sélectionné : ' + result.display_name;
                } catch (error) {
                    status.textContent = error.message || 'Impossible de rechercher ce lieu. Réessayez.';
                } finally {
                    searchButton.disabled = false;
                }
            }

            searchButton.addEventListener('click', searchPlace);
            searchInput.addEventListener('keydown', function (event) {
                if (event.key === 'Enter') {
                    event.preventDefault();
                    searchPlace();
                }
            });
        })();
    </script>

    @error('latitude')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
    @error('longitude')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
</div>
