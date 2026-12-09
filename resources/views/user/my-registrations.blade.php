<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Mes inscriptions — Event Planner</title>

  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <style>
    body { font-family: 'Inter', sans-serif; }
  </style>
</head>
<body class="min-h-screen bg-gray-50">

  <!-- Header -->
  <header class="px-8 py-6 bg-white border-b">
    @if(View::exists('admin.partials.navbar-tailwind'))
      @include('admin.partials.navbar-tailwind')
    @else
      <div class="max-w-6xl mx-auto flex items-center justify-between">
        <a href="{{ route('home') }}" class="text-xl font-bold text-gray-800">
          Event <span class="text-purple-600">Planner</span>
        </a>
      </div>
    @endif
  </header>

  <main class="max-w-6xl mx-auto p-8">
    <div class="flex items-center justify-between mb-8">
      <h1 class="text-2xl md:text-3xl font-bold text-purple-700">Mes inscriptions</h1>
    </div>

    @if(session('success'))
      <div class="mb-6 bg-green-50 border border-green-200 text-green-800 px-5 py-4 rounded-xl text-sm flex items-center gap-3">
        {{ session('success') }}
      </div>
    @endif

    @if(session('error'))
      <div class="mb-6 bg-red-50 border border-red-200 text-red-800 px-5 py-4 rounded-xl text-sm flex items-center gap-3">
        {{ session('error') }}
      </div>
    @endif

    @if($registrations->isEmpty())
      <div class="bg-white rounded-xl shadow-sm p-12 text-center text-gray-500">
        <svg class="w-20 h-20 mx-auto text-gray-300 mb-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
        </svg>
        <p class="text-xl font-medium text-gray-600">Vous n'avez encore aucune inscription.</p>
        <p class="mt-2 text-gray-500">Découvrez nos événements et réservez votre place !</p>
      </div>
    @else
      <div class="bg-white rounded-xl shadow-sm overflow-hidden border border-gray-100">
        <div class="overflow-x-auto">
          <table class="w-full text-left min-w-max">
            <thead class="bg-gray-50">
              <tr>
                <th class="px-6 py-5 text-sm font-semibold text-gray-600">Événement</th>
                <th class="px-6 py-5 text-sm font-semibold text-gray-600">Date d'inscription</th>
                <th class="px-6 py-5 text-sm font-semibold text-gray-600">Statut paiement</th>
                <th class="px-6 py-5 text-sm font-semibold text-gray-600 text-right">Actions</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
              @foreach($registrations as $registration)
                <tr class="hover:bg-gray-50/60 transition-colors" data-event-id="{{ $registration->event?->id ?? '' }}">
                  <td class="px-6 py-5">
                    <div class="flex items-start gap-4">
                      @if($registration->event?->image)
                        <img 
                          src="{{ asset('storage/' . $registration->event->image) }}" 
                          alt="{{ $registration->event->title }}" 
                          class="w-20 h-20 object-cover rounded-lg shadow-sm flex-shrink-0"
                        >
                      @else
                        <div class="w-20 h-20 bg-gray-100 rounded-lg flex items-center justify-center text-gray-400 flex-shrink-0">
                          <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                          </svg>
                        </div>
                      @endif

                      <div class="space-y-1">
                        <div class="font-semibold text-gray-900">
                          {{ $registration->event?->title ?? 'Événement supprimé' }}
                        </div>
                        <div class="text-sm text-gray-600">
                          {{ $registration->event?->start_date?->format('d M Y à H:i') ?? '—' }}
                        </div>
                        <div class="text-sm text-gray-500 space-y-0.5 mt-2">
                          <div><strong>Lieu :</strong> {{ $registration->event?->place ?? '—' }}</div>
                          <div><strong>Catégorie :</strong> {{ $registration->event?->category?->name ?? '—' }}</div>
                          <div><strong>Prix :</strong> {{ $registration->event?->is_free ? 'Gratuit' : number_format($registration->event?->price ?? 0, 2) . ' €' }}</div>
                          <div><strong>Places restantes :</strong> {{ $registration->event?->available_places ?? '?' }}</div>
                        </div>
                      </div>
                    </div>
                  </td>

                  <td class="px-6 py-5 text-sm text-gray-600 whitespace-nowrap">
                    {{ $registration->created_at->format('d M Y') }}
                  </td>

                  <td class="px-6 py-5 whitespace-nowrap">
                    @if($registration->is_paid)
                      <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                        Payé
                      </span>
                    @else
                      <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                        En attente
                      </span>
                    @endif
                  </td>

                  <td class="px-6 py-5 text-right">
                    @if(!$registration->is_paid)
                      <button 
                        class="pay-modal-btn inline-flex items-center px-5 py-2.5 bg-purple-600 text-white text-sm font-medium rounded-lg hover:bg-purple-700 transition shadow-sm"
                        data-registration-id="{{ $registration->id }}"
                        data-event-id="{{ $registration->event?->id }}"
                        data-event-title="{{ $registration->event?->title ?? 'Événement' }}"
                        data-amount="{{ $registration->event?->is_free ? 0 : ($registration->event?->price ?? 0) }}"
                      >
                        Payer maintenant
                      </button>
                    @endif

                    @if(!$registration->is_paid)
                      <form action="{{ route('registrations.destroy', $registration) }}" method="POST" class="inline ml-4">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                                onclick="return confirm('Voulez-vous vraiment annuler cette inscription ?');"
                                class="text-red-600 hover:text-red-800 text-sm font-medium">
                          Annuler
                        </button>
                      </form>
                    @else
                      <span class="text-gray-500 text-sm font-medium">Non annulable (payé)</span>
                    @endif
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>

        <div class="px-6 py-5 border-t bg-gray-50">
          {{ $registrations->links() }}
        </div>
      </div>
    @endif
  </main>

  <!-- Overlay -->
  <div id="overlay" class="fixed inset-0 bg-black/60 hidden z-40 backdrop-blur-sm transition-opacity"></div>

  <!-- Modal Paiement -->
  <div id="modalPayment" class="fixed inset-0 flex items-center justify-center hidden z-50 px-4">
    <div class="bg-white w-full max-w-lg rounded-2xl shadow-2xl overflow-hidden transform transition-all scale-95">
      <div class="p-6 md:p-8">
        <h2 class="text-2xl font-bold text-center text-gray-900">Finaliser votre inscription</h2>
        <p id="payment-event-title" class="text-center text-gray-600 mt-2 font-medium"></p>

        <div class="mt-6 bg-gray-50 p-5 rounded-xl">
          <div class="flex justify-between items-center text-lg">
            <span class="font-medium text-gray-700">Montant à payer :</span>
            <span id="payment-amount-display" class="font-bold text-purple-700"></span>
          </div>
        </div>

        <div class="mt-8">
          <label class="block text-base font-semibold text-gray-800 mb-4">Mode de paiement</label>
          
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <!-- PayPal -->
            <label class="relative group flex flex-col items-center p-6 border-2 rounded-xl cursor-pointer transition-all hover:border-purple-500 hover:shadow-md peer-checked:border-purple-600 peer-checked:bg-purple-50/40">
              <input type="radio" name="payment_method" value="paypal" class="absolute opacity-0 peer" data-price-required="true">
              <div class="text-5xl mb-4">PayPal</div>
              <span class="text-base font-semibold">Paiement sécurisé en ligne</span>
              <span class="absolute -top-2 -right-2 bg-purple-600 text-white text-xs px-2.5 py-1 rounded-full font-medium opacity-0 group-hover:opacity-100 peer-checked:opacity-100 transition">
                Recommandé
              </span>
            </label>

            <!-- Sur place / Cash -->
            <label class="relative group flex flex-col items-center p-6 border-2 rounded-xl cursor-pointer transition-all hover:border-emerald-500 hover:shadow-md peer-checked:border-emerald-600 peer-checked:bg-emerald-50/40">
              <input type="radio" name="payment_method" value="cash" class="absolute opacity-0 peer" checked>
              <div class="text-5xl mb-4">💵</div>
              <span class="text-base font-semibold">Payer sur place</span>
              <span class="text-sm text-gray-500 mt-2 text-center">Espèces ou carte le jour de l'événement</span>
            </label>
          </div>
        </div>

        <div class="mt-10 flex gap-4">
          <button id="cancelPaymentBtn" class="flex-1 py-3.5 px-6 border border-gray-300 rounded-xl text-gray-700 font-medium hover:bg-gray-50 transition">
            Annuler
          </button>

          <button id="confirmPaymentBtn" class="flex-1 py-3.5 px-6 bg-purple-600 text-white rounded-xl font-semibold hover:bg-purple-700 transition disabled:opacity-50 disabled:cursor-not-allowed" disabled>
            Confirmer le paiement
          </button>
        </div>
      </div>
    </div>
  </div>

  <script>
  (function () {
    const overlay       = document.getElementById('overlay');
    const modal         = document.getElementById('modalPayment');
    const cancelBtn     = document.getElementById('cancelPaymentBtn');
    const confirmBtn    = document.getElementById('confirmPaymentBtn');
    const amountDisplay = document.getElementById('payment-amount-display');

    let currentRegId    = null;
    let currentEventId  = null;
    let currentAmount   = 0;

    // Activer le bouton Confirmer quand un choix est fait
    document.querySelectorAll('input[name="payment_method"]').forEach(radio => {
      radio.addEventListener('change', () => {
        confirmBtn.disabled = false;
      });
    });

    document.querySelectorAll('.pay-modal-btn').forEach(btn => {
      btn.addEventListener('click', function () {
        currentRegId   = this.dataset.registrationId;
        currentEventId = this.dataset.eventId;
        currentAmount  = parseFloat(this.dataset.amount) || 0;

        document.getElementById('payment-event-title').textContent = this.dataset.eventTitle || 'Événement';
        amountDisplay.textContent = currentAmount === 0 ? 'Gratuit' : currentAmount.toFixed(2) + ' €';

        // Gestion événement gratuit → désactiver PayPal
        const paypalLabel = document.querySelector('input[value="paypal"]').closest('label');
        if (currentAmount === 0) {
          paypalLabel.classList.add('opacity-50', 'cursor-not-allowed', 'pointer-events-none');
          document.querySelector('input[value="paypal"]').disabled = true;
        } else {
          paypalLabel.classList.remove('opacity-50', 'cursor-not-allowed', 'pointer-events-none');
          document.querySelector('input[value="paypal"]').disabled = false;
        }

        overlay.classList.remove('hidden');
        modal.classList.remove('hidden');
        confirmBtn.disabled = true; // reset
      });
    });

    function closeModal() {
      overlay.classList.add('hidden');
      modal.classList.add('hidden');
      currentRegId = currentEventId = null;
      confirmBtn.disabled = true;
    }

    cancelBtn?.addEventListener('click', closeModal);
    overlay?.addEventListener('click', closeModal);

    confirmBtn?.addEventListener('click', async function () {
      const method = document.querySelector('input[name="payment_method"]:checked')?.value;
      if (!method) {
        alert("Veuillez sélectionner un mode de paiement.");
        return;
      }

      this.disabled = true;
      this.innerHTML = '<span class="animate-pulse">Traitement...</span>';

      try {
        const response = await fetch(`/events/${currentEventId}/record-payment`, {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json'
          },
          body: JSON.stringify({
            method,
            reference: method === 'paypal' ? `paypal-${Date.now()}` : null,
            registration_id: currentRegId,
            amount: currentAmount
          })
        });

        const data = await response.json();

        if (!response.ok) {
          throw new Error(data.message || "Erreur lors de l'enregistrement du paiement");
        }

        // Mise à jour visuelle
        const row = document.querySelector(`tr[data-event-id="${currentEventId}"]`);
        if (row) {
          row.querySelector('td:nth-child(3)').innerHTML = 
            '<span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">Payé</span>';
          
          row.querySelector('.pay-modal-btn')?.remove();
        }

        alert(data.message || "Votre paiement a été enregistré avec succès !");
        closeModal();

      } catch (err) {
        alert(err.message || "Une erreur est survenue. Veuillez réessayer.");
        console.error(err);
      } finally {
        this.disabled = false;
        this.textContent = "Confirmer le paiement";
      }
    });

    document.addEventListener('keydown', e => {
      if (e.key === 'Escape') closeModal();
    });
  })();
  </script>
</body>
</html>