<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>{{ $event->title ?? 'Événement' }} — Event Planner</title>

  <!-- CSRF meta (required for AJAX) -->
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.bunny.net/css?family=figtree:400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  <style>
    body{ font-family:'Figtree',sans-serif; background:#f8fafc; color:#0f172a; }

    /* HERO */
    .event-hero {
      height: 420px;
      position: relative;
      border-radius: 12px;
      overflow: hidden;
      margin-bottom: 2rem;
      background-color:#111827;
    }
    .event-hero img { width:100%; height:100%; object-fit:cover; object-position:center; filter: contrast(0.95) brightness(.7); display:block; }
    .event-hero .overlay { position:absolute; inset:0; background: linear-gradient(180deg, rgba(2,6,23,0.35), rgba(2,6,23,0.55)); }
    .event-hero .hero-body { position:absolute; z-index:2; inset:0; display:flex; flex-direction:column; justify-content:center; align-items:center; text-align:center; padding:1.5rem; color:#fff; }

    .event-title { font-size: 2.4rem; font-weight: 800; letter-spacing: 0.5px; margin-bottom: .5rem; }
    .event-sub { font-size: 1rem; color: rgba(255,255,255,0.95); }

    .container-main { max-width:1100px; margin:0 auto; padding:2rem; }

    .info-card { background:#fff; border-radius:12px; padding:1rem; box-shadow:0 8px 24px rgba(2,6,23,0.04); border:1px solid rgba(15,23,42,0.04); }

    .event-image {
      width:100%;
      max-height:320px;
      object-fit:cover;
      object-position:center;
      border-radius:12px;
      box-shadow: 0 18px 40px rgba(15,23,42,0.12);
      border: 1px solid rgba(15,23,42,0.04);
      display:block;
    }

    .btn-register {
      display:inline-flex; align-items:center; gap:.5rem;
      padding:.55rem .9rem; border-radius:10px; font-weight:700;
      color:#fff; background: linear-gradient(90deg,#7C3AED 0%, #6366F1 100%); border:none;
      box-shadow: 0 10px 28px rgba(124,58,237,0.15); text-decoration:none; cursor:pointer;
    }
    .btn-register:hover { transform:translateY(-2px); box-shadow:0 14px 36px rgba(124,58,237,0.22); }

    .btn-unregister {
      display:inline-flex; align-items:center; gap:.5rem;
      padding:.45rem .85rem; border-radius:10px; font-weight:700;
      color:#fff; background: linear-gradient(90deg,#ef4444 0%, #dc2626 100%); border:none;
      box-shadow: 0 8px 20px rgba(220,38,38,0.12); cursor:pointer;
    }
    .btn-unregister:hover { transform:translateY(-2px); }

    .btn-more {
      display:inline-flex; align-items:center; gap:.45rem;
      padding:.5rem .85rem; border-radius:10px; font-weight:700;
      color:#7C3AED; background:transparent; border:2px solid rgba(124,58,237,0.12); text-decoration:none;
    }
    .btn-more:hover { background: linear-gradient(90deg,#7C3AED 0%, #6366F1 100%); color:#fff; border-color:transparent; }

    .btn-paid {
      display:inline-flex; align-items:center; gap:.5rem;
      padding:.55rem .9rem; border-radius:10px; font-weight:700;
      color:#fff; background:#198754; border:none;
      box-shadow: 0 10px 28px rgba(25,135,84,0.15); cursor:default;
    }

    .label { font-size:.8rem; color:#6b7280; font-weight:700; }
    .value { font-size:1rem; color:#0f172a; font-weight:700; }

    .payment-option { display:flex; align-items:center; gap:.75rem; padding:.6rem; border-radius:10px; border:1px solid #e6e9f2; cursor:pointer; }
    .payment-option input { appearance:none; width:18px; height:18px; border-radius:50%; border:2px solid #cbd5e1; display:inline-block; position:relative; }
    .payment-option input:checked { background: linear-gradient(90deg,#7C3AED,#6366F1); border-color: transparent; box-shadow:0 6px 18px rgba(99,102,241,0.12); }
    .payment-logos { display:flex; gap:.6rem; align-items:center; }

    #paymentAlertContainer { min-height: 48px; }

    @media(max-width:768px){
      .event-title { font-size:1.6rem; }
      .event-hero { height: 320px; }
      .container-main { padding:1rem; }
    }
    @media(max-width:420px){
      .event-hero { height:260px; }
      .event-title { font-size:1.35rem; }
    }
  </style>
</head>
<body>

<header class="py-4 bg-white border-bottom">
  @if(View::exists('admin.partials.navbar-tailwind'))
    @include('admin.partials.navbar-tailwind')
  @else
    <div class="container d-flex justify-content-between align-items-center">
      <a href="{{ route('home') }}" class="text-decoration-none"><span class="h4 m-0">Event <span style="color:#7C3AED">Planner</span></span></a>
      <div>
        @auth
          <span class="me-3">{{ Auth::user()->name }}</span>
        @else
          <a href="{{ route('login') }}" class="me-2">Login</a>
        @endauth
      </div>
    </div>
  @endif
</header>

<main class="container-main">

  @if(session('success'))
    <div class="alert alert-success" role="status">{{ session('success') }}</div>
  @endif
  @if($errors->any())
    <div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>
  @endif

@php
if (!isset($event) || !$event) {
    abort(404);
}
@endphp

  @php
    $imageUrl = null;
    if (!empty($event->image) && \Illuminate\Support\Str::startsWith($event->image, ['http://','https://'])) {
        $imageUrl = $event->image;
    } elseif (!empty($event->image)) {
        $imageUrl = asset('storage/' . ltrim($event->image, '/'));
    } else {
        $imageUrl = 'https://images.unsplash.com/photo-1501281668745-f7f57925c3b4?auto=format&fit=crop&q=80';
    }

    $start = $event->start_date ? \Carbon\Carbon::parse($event->start_date) : null;
    $end   = $event->end_date   ? \Carbon\Carbon::parse($event->end_date)   : null;
  @endphp

  <section class="event-hero mb-4 rounded-3">
    <img src="{{ $imageUrl }}" alt="Bannière de l'événement">
    <div class="overlay"></div>
    <div class="hero-body text-white text-center">
      <div class="mb-2"><a href="{{ route('home') }}" class="btn btn-sm btn-light" style="opacity:.9">← Retour</a></div>
      <h1 class="event-title">{{ $event->title }}</h1>
      <div class="event-sub">
        @if($start)
          <strong>{{ $start->translatedFormat('d F Y') }}</strong>
          @if($start->format('H:i') !== '00:00') — {{ $start->format('H:i') }} @endif
          @if($end)
            → <strong>{{ $end->translatedFormat('d F Y') }}</strong>
            @if($end->format('H:i') !== '00:00') — {{ $end->format('H:i') }} @endif
          @endif
        @endif
        @if($event->place)
          • {{ $event->place }}
        @endif
      </div>
    </div>
  </section>

  <div class="row g-4">
    <div class="col-lg-8">
      <div class="info-card mb-4">
        <h3 class="mb-3">Description</h3>
        <div class="mb-3" style="color:#374151; line-height:1.7;">
          {!! nl2br(e($event->description)) !!}
        </div>
        <hr>
      </div>

      @if(isset($relatedEvents) && $relatedEvents->count())
        <div class="info-card">
          <h5>Événements similaires</h5>
          <div class="row g-3 mt-2">
            @foreach($relatedEvents as $r)
              <div class="col-md-6">
                <a href="{{ route('events.show', $r) }}" class="text-decoration-none">
                  <div class="d-flex gap-3 align-items-center">
                    <img src="{{ $r->image ? asset('storage/'.$r->image) : 'https://i.pravatar.cc/80' }}" alt="" class="rounded" style="width:80px;height:60px;object-fit:cover;">
                    <div>
                      <div class="fw-bold text-dark">{{ \Illuminate\Support\Str::limit($r->title, 60) }}</div>
                      <div class="text-muted small">{{ optional($r->start_date)->format('d M Y') }}</div>
                    </div>
                  </div>
                </a>
              </div>
            @endforeach
          </div>
        </div>
      @endif
    </div>

    <div class="col-lg-4">
      <div class="info-card mb-4 text-center">
        <div id="paymentAlertContainer" class="mb-3"></div>

        <div class="mb-3">
          <div class="label">Tarif</div>
          <div class="value">
            @if($event->is_free)
              Gratuit
            @elseif($event->price && $event->price > 0)
              {{ number_format($event->price, 2, ',', ' ') }} TND
            @else
              —
            @endif
          </div>
        </div>

        <div class="mb-3">
          <div class="label">Places restantes</div>
          <div class="value">
            @if(isset($event->capacity) && $event->capacity > 0)
              <span id="available-places">{{ $event->available_places }}</span>
            @else
              Illimité
            @endif
          </div>
        </div>

        <div class="mb-4">
          <div class="label">Catégorie</div>
          <div class="value">{{ optional($event->category)->name ?? '—' }}</div>
        </div>

        @auth
          @if($isRegistered)
            @if($isPaid)
              <button class="btn-paid w-100" disabled>
                <i class="fas fa-check-circle me-2"></i> Payé
              </button>
              <div class="mt-3 text-center text-muted small">
                <i class="fas fa-info-circle me-1"></i> Cette inscription est payée et ne peut plus être annulée.
              </div>
            @else
              <!-- Formulaire de paiement -->
              <form id="paymentForm" class="mt-3">
                @csrf
                <input type="hidden" name="amount" value="{{ $event->price ?? 0 }}">

                <div class="mb-2 text-start">
                  <div class="label mb-2">Choisir le mode de paiement</div>

                  <label class="payment-option mb-2" for="pm_paypal">
                    <input type="radio" id="pm_paypal" name="pm" value="paypal" checked>
                    <div class="d-flex align-items-center justify-content-between w-100">
                      <div>
                        <div class="fw-semibold">PayPal</div>
                        <div class="text-muted small">Paiement en ligne sécurisé</div>
                      </div>
                      <div class="payment-logos">
                        <img src="https://www.paypalobjects.com/webstatic/mktg/logo/pp_cc_mark_111x69.jpg" alt="PayPal" style="height:26px;">
                      </div>
                    </div>
                  </label>

                  <label class="payment-option" for="pm_visa">
                    <input type="radio" id="pm_visa" name="pm" value="visa">
                    <div class="d-flex align-items-center justify-content-between w-100">
                      <div>
                        <div class="fw-semibold">Carte Visa</div>
                        <div class="text-muted small">Paiement sécurisé par carte bancaire</div>
                      </div>
                      <i class="fab fa-cc-visa fa-2x" style="color: #142787;"></i>
                    </div>
                  </label>
                </div>

                <button id="payNowBtn" type="submit" class="btn-register w-100">
                  Payer {{ number_format($event->price ?? 0, 2, ',', ' ') }} TND
                </button>
              </form>

              <!-- Désinscription (uniquement si NON payé) -->
              <form id="unregisterForm" method="POST" action="{{ route('events.unregister', $event) }}" class="mt-3">
                @csrf
                @method('DELETE')
                <button id="unregisterBtn" type="submit" class="btn-unregister w-100">
                  Se désinscrire
                </button>
              </form>
            @endif
          @else
            @if($event->hasAvailablePlaces())
              <form id="registerForm" method="POST" action="{{ route('events.register', $event) }}">
                @csrf
                <button id="registerBtn" type="submit" class="btn-register w-100">S'inscrire</button>
              </form>
            @else
              <button class="btn btn-secondary w-100" disabled>Complet</button>
            @endif
          @endif
        @else
          <a href="{{ route('login') }}" class="btn-register w-100">Se connecter pour s'inscrire / payer</a>
        @endauth

      </div>
    </div>
  </div>

  <section class="info-card mt-4">
    <h2 class="h4">Localisation</h2>
    <p class="mb-3">{{ $event->place }}</p>
    @if($event->latitude !== null && $event->longitude !== null)
      <div class="ratio ratio-16x9 mb-3">
        <iframe
          title="Carte de localisation de {{ $event->title }}"
          src="https://maps.google.com/maps?q={{ urlencode($event->latitude.','.$event->longitude) }}&amp;z=15&amp;output=embed"
          loading="lazy"
          referrerpolicy="no-referrer-when-downgrade"
          allowfullscreen
        ></iframe>
      </div>
      <a class="btn btn-outline-primary" target="_blank" rel="noopener noreferrer"
         href="https://www.google.com/maps/dir/?api=1&amp;destination={{ urlencode($event->latitude.','.$event->longitude) }}">
        Ouvrir l’itinéraire dans Google Maps
      </a>
    @else
      <a class="btn btn-outline-primary" target="_blank" rel="noopener noreferrer"
         href="https://www.google.com/maps/search/?api=1&amp;query={{ urlencode($event->place) }}">
        Rechercher ce lieu dans Google Maps
      </a>
    @endif
  </section>

  @auth
    <section class="info-card mt-4">
      <h2 class="h4">Poser une question sur cet événement</h2>
      <form method="POST" action="{{ route('events.questions.store', $event) }}">
        @csrf
        <label class="form-label" for="event-question">Votre question</label>
        <textarea class="form-control mb-3" id="event-question" name="message" rows="4" maxlength="10000" required>{{ old('message') }}</textarea>
        <button class="btn btn-primary" type="submit">Envoyer à l’administrateur</button>
      </form>
    </section>
  @endauth
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" defer></script>

<script>
// Helper CSRF
function getCsrfToken() {
  const meta = document.querySelector('meta[name="csrf-token"]');
  return meta ? meta.content : null;
}

document.addEventListener('DOMContentLoaded', function () {
  const paymentForm = document.getElementById('paymentForm');
  if (!paymentForm) return;

  const payNowBtn = document.getElementById('payNowBtn');
  const alertContainer = document.getElementById('paymentAlertContainer');

  function showAlert(type, message) {
    alertContainer.innerHTML = `
      <div class="alert alert-${type} alert-dismissible fade show" role="alert">
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>`;
  }

  paymentForm.addEventListener('submit', async function (e) {
    e.preventDefault();

    const method = paymentForm.querySelector('input[name="pm"]:checked')?.value || 'paypal';

    if (!confirm(`Confirmer le paiement par ${method === 'visa' ? 'Visa' : 'PayPal'} ?`)) {
      return;
    }

    payNowBtn.disabled = true;
    payNowBtn.textContent = 'Traitement…';

    try {
      const response = await fetch("{{ route('events.record_payment', $event) }}", {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': getCsrfToken(),
          'Accept': 'application/json'
        },
        body: JSON.stringify({
          method: method,
          amount: {{ $event->price ?? 0 }},
          reference: method === 'paypal' ? 'paypal-' + Date.now() : (method === 'visa' ? 'visa-' + Date.now() : null)
        })
      });

      const data = await response.json();

      if (!response.ok) {
        throw new Error(data.message || 'Erreur lors du traitement du paiement');
      }

      showAlert('success', data.message || 'Paiement enregistré avec succès !');

      // Mise à jour immédiate du bouton
      payNowBtn.disabled = true;
      payNowBtn.textContent = 'Payé';
      payNowBtn.classList.remove('btn-register');
      payNowBtn.classList.add('btn-success');

      // Mise à jour places disponibles
      if (data.available_places !== undefined) {
        document.getElementById('available-places').textContent = data.available_places;
      }

      // Notification vers "Mes inscriptions"
      localStorage.setItem('registration_changed', JSON.stringify({
        action: 'paid',
        event_id: {{ $event->id }},
        registration_id: data.registration_id ?? null,
        ts: Date.now()
      }));

      setTimeout(() => localStorage.removeItem('registration_changed'), 2000);

    } catch (err) {
      showAlert('danger', err.message || 'Erreur réseau. Veuillez réessayer.');
      payNowBtn.disabled = false;
      payNowBtn.textContent = 'Payer {{ number_format($event->price ?? 0, 2, ',', ' ') }} TND';
    }
  });
});
</script>

<script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
</body>
</html>