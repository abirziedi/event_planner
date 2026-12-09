<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Event Planner</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF token meta (required for forms & AJAX) -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font -->
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body{
            font-family:'Figtree',sans-serif;
            background:#f8fafc;
            color:#0f172a;
        }

        /* NAVBAR */
        .navbar{
            background:#fff;
            box-shadow:0 4px 15px rgba(0,0,0,.05);
        }
        .navbar-brand{
            font-weight:800;
            font-size:1.6rem;
        }
        .navbar-brand span{color:#6366f1;}
        .nav-link{font-weight:600;color:#475569;}
        .nav-btn{
            background:#6366f1;
            color:#fff;
            padding:.45rem 1.2rem;
            border-radius:6px;
            font-weight:600;
            text-decoration:none;
        }

        /* user dropdown simplified */
        .user-btn {
            display:flex;
            align-items:center;
            gap:10px;
            padding:6px 10px;
            border-radius:999px;
            background: transparent;
            border: none;
            box-shadow: none;
            transition: transform .12s ease, background .12s ease;
            cursor: pointer;
        }
        .user-btn:hover { transform: translateY(-2px); background: rgba(99,102,241,0.06); }
        .user-avatar { width:42px; height:42px; border-radius:50%; object-fit:cover; border: 2px solid #fff; box-shadow: 0 6px 18px rgba(15,23,42,0.06); }
        .user-name, .user-email { font-weight:700; font-size:0.95rem; color:#0f172a; line-height:1; margin:0; }
        .user-email { font-size:0.85rem; opacity:0.75; }

        /* Minimal dropdown */
        .user-dropdown { min-width:180px; border-radius:8px; background:#fff; border:1px solid rgba(15,23,42,0.04); box-shadow:0 8px 20px rgba(2,6,23,0.06); }
        .user-dropdown a, .user-dropdown form button { display:block; padding:10px 12px; text-decoration:none; color:#0f172a; font-weight:600; font-size:0.92rem; border-bottom:1px solid rgba(15,23,42,0.03); background:transparent; }
        .user-dropdown a:hover, .user-dropdown form button:hover { background: linear-gradient(90deg,#7c3aed10,#6366f110); color:#5b21b6; }
        .user-dropdown .dropdown-header { padding:10px 12px; border-bottom:1px solid rgba(15,23,42,0.03); }

        /* Buttons for welcome: register + view more */
        .btn-event {
            display:inline-block;
            background:#6366f1;
            color:#fff;
            padding:.45rem .85rem;
            border-radius:6px;
            font-weight:600;
            text-decoration:none;
            transition: background .12s ease;
        }
        .btn-event:hover { background:#4f46e5; }

        .btn-register {
            display:inline-block;
            background: linear-gradient(90deg,#10B981,#059669);
            color:#fff;
            padding:.45rem .85rem;
            border-radius:6px;
            font-weight:600;
            text-decoration:none;
            border:none;
            cursor:pointer;
            transition: filter .12s ease;
        }
        .btn-register:hover { filter:brightness(.95); }

        /* layout + other page styles (kept) */
        .hero{ height:420px; max-width:1400px; margin:2rem auto; background: linear-gradient(rgba(0,0,0,.65),rgba(0,0,0,.75)), url("https://images.unsplash.com/photo-1540575467063-178a50c2df87") center/cover; display:flex; align-items:center; justify-content:center; text-align:center; }
        .hero h1{ color:#fff; font-weight:800; font-size:3rem; letter-spacing:2px; }

        .events{padding:4rem 0;background:#fff;}
        .events-title{ font-size:1.8rem; font-weight:800; }
        .events-title span{color:#7c3aed;}
        .filters{display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:1rem;margin-bottom:2.5rem;}
        .filters-right{display:flex;gap:.8rem;flex-wrap:wrap;}
        .filters input,.filters select{height:42px;border-radius:8px;border:1px solid #cbd5f5;padding:0 .8rem;font-size:.9rem;}
        .event-card{background:#fff;border-radius:14px;overflow:hidden;box-shadow:0 8px 20px rgba(0,0,0,.06);transition:.3s;height:100%;}
        .event-card:hover{transform:translateY(-6px);box-shadow:0 16px 30px rgba(0,0,0,.12);}
        .event-card img{width:100%;height:190px;object-fit:cover;}
        .event-body{padding:1.2rem;}
        .event-body h5{font-weight:700;font-size:1.05rem;margin-bottom:.6rem;}
        .meta{font-size:.85rem;color:#64748b;}
        .price{font-weight:700;color:#6366f1;}
        .badge{background:#6366f1;color:#fff;border-radius:20px;padding:.25rem .7rem;font-size:.75rem;}
        .load-more{margin:3rem auto 0;display:block;background:#6366f1;color:#fff;border:none;padding:.7rem 2.2rem;border-radius:6px;font-weight:600;}
        footer{background:#1e1b4b;color:#c7d2fe;padding:3rem 0 2rem;text-align:center;}
        footer a{color:#c7d2fe;margin:0 .8rem;text-decoration:none;}footer a:hover{color:#fff;}
        .subscribe-form{display:flex;gap:.7rem;justify-content:center;margin:1.5rem 0;}
        .search-container {flex: 1;min-width: 200px;position: relative;}
        .search-container input[type="text"] {width: 100%;padding: 0.75rem 1rem 0.75rem 2.8rem;border: 1px solid #cbd5e1;border-radius: 6px;font-size: 0.95rem;}
        .search-icon {position: absolute;left: 1rem;top: 50%;transform: translateY(-50%);color: #94a3b8;pointer-events: none;}
        .event-banner {height: 450px;border-radius: 15px;margin: 2rem 0;background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), url('https://images.unsplash.com/photo-1533174072545-7a4b6ad7a6c3?auto=format&fit=crop&q=80') center/cover;display: flex;flex-direction: column;justify-content: center;padding: 0 4rem;color: white;position: relative;}
        .btn-back {position: absolute; top: 20px; left: 20px;background: #7c3aed; color: white; border: none;padding: 5px 15px; border-radius: 5px; font-size: 0.8rem;}
        .event-banner h1 { font-weight: 800; font-size: 3.5rem; margin: 0; }
        .event-banner p { font-size: 1.5rem; font-weight: 600; }
        .btn-book { 
            background: #7c3aed; 
            color: white; 
            border: none; 
            padding: 12px 35px; 
            border-radius: 10px; 
            font-weight: 700;
            font-size: 1rem;
            box-shadow: 0 8px 20px rgba(124,58,237,0.18);
            cursor: pointer;
            transition: transform .12s ease, box-shadow .12s ease, filter .12s ease;
            width: fit-content; 
            margin-top: 1rem; 
        }
        .btn-book:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 30px rgba(124,58,237,0.22);
            filter: brightness(.98);
        }
        .info-label { color: #64748b; font-weight: 700; font-size: 1.1rem; margin-bottom: 1rem; }
        .info-value { color: #6366f1; font-weight: 700; }
        .description-text { color: #64748b; line-height: 1.6; font-size: 0.95rem; }
        .card-event { border: none; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); overflow: hidden; }
        .card-event img { height: 160px; object-fit: cover; }
        .card-event h6 { font-weight: 700; font-size: 0.9rem; margin: 10px 0; }
        .badge-type { position: absolute; top: 10px; left: 10px; font-size: 0.6rem; }
        .page-content { padding-bottom: 6rem; }
        .user-feedback-section { background: #f1f5f9; }
        .review-card { border: 0; border-radius: 14px; box-shadow: 0 6px 20px rgba(15,23,42,.06); }
        .feedback-action-button,
        .feedback-action-button:focus {
            color: #fff;
            background-color: #7A39E8;
            border-color: #7A39E8;
        }
        .feedback-action-button:hover,
        .feedback-action-button:active {
            color: #fff;
            background-color: #682bd0;
            border-color: #682bd0;
        }
        .feedback-action-button:focus-visible {
            box-shadow: 0 0 0 .25rem rgba(122, 57, 232, .25);
        }
        .review-display-stars { color: #f59e0b; letter-spacing: .12rem; }
        .review-input-stars { display: inline-flex; flex-direction: row-reverse; justify-content: flex-end; gap: .2rem; }
        .review-input-stars input { position: absolute; opacity: 0; pointer-events: none; }
        .review-input-stars label { color: #cbd5e1; cursor: pointer; font-size: 1.8rem; line-height: 1; }
        .review-input-stars input:checked ~ label,
        .review-input-stars label:hover,
        .review-input-stars label:hover ~ label { color: #f59e0b; }
        .review-input-stars input:focus-visible + label { outline: 2px solid #6366f1; outline-offset: 3px; }

        @media(max-width:576px){
            .filters{flex-direction:column;align-items:flex-start;}
            .subscribe-form{flex-direction:column;}
            .subscribe-form input{width:100%;}
            .event-banner {padding: 0 2rem;}
            .event-banner h1 {font-size: 2rem;}
            .page-content { padding-bottom: 5rem; }
        }
        /* Violet theme for action buttons: primary (S'inscrire) + outline/secondary (Voir plus) */

/* Desktop / default */
.btn-register {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: .5rem;
  padding: .45rem .9rem;
  border-radius: 10px;
  font-weight: 700;
  font-size: .92rem;
  color: #ffffff;
  background: linear-gradient(90deg,#7C3AED 0%, #6366F1 100%);
  border: none;
  box-shadow: 0 8px 20px rgba(124,58,237,0.18);
  cursor: pointer;
  transition: transform .12s ease, box-shadow .12s ease, filter .12s ease;
}

/* Slight lift on hover/focus */
.btn-register:hover,
.btn-register:focus {
  transform: translateY(-2px);
  box-shadow: 0 12px 30px rgba(124,58,237,0.22);
  filter: brightness(.98);
  outline: none;
}

/* Outline / secondary button but still violet-themed */
.btn-event {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: .45rem;
  padding: .42rem .85rem;
  border-radius: 10px;
  font-weight: 700;
  font-size: .9rem;
  color: #6B21B6; /* purple */
  background: transparent;
  border: 2px solid rgba(124,58,237,0.12);
  box-shadow: none;
  transition: background .12s ease, color .12s ease, transform .12s ease;
}

/* When hovering the outline, fill with purple gradient and invert text */
.btn-event:hover,
.btn-event:focus {
  background: linear-gradient(90deg,#7C3AED 0%, #6366F1 100%);
  color: #fff;
  border-color: transparent;
  transform: translateY(-2px);
  box-shadow: 0 10px 26px rgba(99,102,241,0.12);
  outline: none;
}

/* Make buttons responsive: stacked on small screens */
@media (max-width: 576px) {
  .btn-register,
  .btn-event {
    display: block;
    width: 100%;
    text-align: center;
  }
  .btn-event { margin-top: .5rem; }
}

/* Optional small visual tweak when disabled */
.btn-register:disabled,
.btn-event.disabled,
.btn-event[disabled] {
  opacity: .6;
  cursor: not-allowed;
  transform: none;
  box-shadow: none;
}
/* Container qui sépare les boutons : Voir plus (gauche) | S'inscrire (droite) */
.btn-group-between {
  gap: 12px; /* espace entre les boutons */
}

/* Conserver l'apparence sur petits écrans : empiler les boutons */
@media (max-width: 576px) {
  .btn-group-between {
    flex-direction: column;
    align-items: stretch;
  }
  .btn-event,
  .btn-register {
    width: 100%;
  }
  .btn-event {
    order: 1; /* voir plus en haut si tu souhaites l'inverse, ajuste */
  }
  .btn-register {
    order: 2;
    margin-top: 8px;
  }
}

/* Optionnel : forcer "Voir plus" à s'aligner à gauche et "S'inscrire" à droite on wider screens */
@media (min-width: 577px) {
  .btn-event { margin-right: auto; }   /* pousse btn-event sur la gauche */
  .btn-register { margin-left: 0; }    /* btn-register reste à droite */
}
/* Violet registration count badge */
.badge-registration {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: .25rem;
  padding: .18rem .55rem;
  border-radius: 999px;
  font-weight: 800;
  font-size: .78rem;
  color: #ffffff;
  background: linear-gradient(90deg, #7C3AED 0%, #6366F1 100%);
  box-shadow: 0 8px 20px rgba(99,102,241,0.12);
  line-height: 1;
}

/* Style pour le bouton "Voir plus de détails" */
.btn-view-more-details {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: .5rem;
  padding: .6rem 1.5rem;
  border-radius: 10px;
  font-weight: 700;
  font-size: 1rem;
  color: #7C3AED;
  background: transparent;
  border: 2px solid rgba(124,58,237,0.3);
  cursor: pointer;
  transition: all 0.3s ease;
  margin: 2.5rem auto 0;
  text-decoration: none;
}

.btn-view-more-details:hover {
  background: linear-gradient(90deg,#7C3AED 0%, #6366F1 100%);
  color: #fff;
  border-color: transparent;
  transform: translateY(-3px);
  box-shadow: 0 12px 30px rgba(99,102,241,0.2);
  text-decoration: none;
}

.btn-view-more-details i {
  transition: transform 0.3s ease;
}

.btn-view-more-details:hover i {
  transform: translateX(5px);
}

/* Animation pour le bouton */
@keyframes pulse {
  0% { box-shadow: 0 0 0 0 rgba(124, 58, 237, 0.4); }
  70% { box-shadow: 0 0 0 10px rgba(124, 58, 237, 0); }
  100% { box-shadow: 0 0 0 0 rgba(124, 58, 237, 0); }
}

.btn-view-more-details.pulse {
  animation: pulse 2s infinite;
}

/* Style pour le spinner de chargement */
.loading-spinner {
  display: none;
  width: 40px;
  height: 40px;
  border: 4px solid rgba(99,102,241,0.2);
  border-top: 4px solid #6366f1;
  border-radius: 50%;
  animation: spin 1s linear infinite;
  margin: 2rem auto;
}

@keyframes spin {
  0% { transform: rotate(0deg); }
  100% { transform: rotate(360deg); }
}

/* Container pour les événements supplémentaires */
#additionalEventsContainer {
  display: none; /* Caché par défaut */
}

/* Animation pour l'apparition des nouveaux événements */
.fade-in {
  animation: fadeIn 0.5s ease-in;
}

@keyframes fadeIn {
  from { opacity: 0; transform: translateY(20px); }
  to { opacity: 1; transform: translateY(0); }
}

/* Bouton pour réduire les événements */
.btn-show-less {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: .5rem;
  padding: .6rem 1.5rem;
  border-radius: 10px;
  font-weight: 700;
  font-size: 1rem;
  color: #64748b;
  background: transparent;
  border: 2px solid rgba(100,116,139,0.3);
  cursor: pointer;
  transition: all 0.3s ease;
  margin: 2.5rem auto 0;
}

.btn-show-less:hover {
  background: #f1f5f9;
  color: #475569;
  transform: translateY(-3px);
}

.btn-show-less i {
  transition: transform 0.3s ease;
}

.btn-show-less:hover i {
  transform: translateY(-2px);
}

/* Style pour l'indicateur de compteur */
.events-count-badge {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  padding: 0.25rem 0.75rem;
  background: #e0e7ff;
  color: #4f46e5;
  border-radius: 20px;
  font-weight: 600;
  font-size: 0.85rem;
  margin-left: 0.5rem;
}

/* Style pour la modale d'inscription (similaire à l'edit modal) */
.register-modal {
  position: fixed;
  inset: 0;
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 9999;
  background: rgba(0, 0, 0, 0.5);
  opacity: 0;
  visibility: hidden;
  transition: opacity 0.3s ease, visibility 0.3s ease;
}

.register-modal.active {
  opacity: 1;
  visibility: visible;
}

.register-modal-content {
  background: #fff;
  width: 90%;
  max-width: 400px;
  border-radius: 16px;
  box-shadow: 0 20px 50px rgba(0, 0, 0, 0.25);
  overflow: hidden;
  transform: translateY(20px);
  transition: transform 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
}

.register-modal.active .register-modal-content {
  transform: translateY(0);
}

.register-modal-header {
  padding: 1.5rem;
  text-align: center;
  border-bottom: 1px solid #f1f5f9;
}

.register-modal-header h3 {
  font-size: 1.5rem;
  font-weight: 700;
  color: #0f172a;
  margin: 0;
}

.register-modal-body {
  padding: 1.5rem;
}

.register-modal-actions {
  display: flex;
  gap: 0.75rem;
}

.register-modal-btn {
  flex: 1;
  padding: 0.75rem;
  border-radius: 10px;
  font-weight: 600;
  font-size: 0.95rem;
  border: none;
  cursor: pointer;
  transition: all 0.2s ease;
  text-align: center;
}

.register-modal-cancel {
  background: transparent;
  color: #64748b;
  border: 2px solid #e2e8f0;
}

.register-modal-cancel:hover {
  background: #f8fafc;
  border-color: #cbd5e1;
}

.register-modal-confirm {
  background: linear-gradient(90deg, #7C3AED 0%, #6366F1 100%);
  color: white;
  box-shadow: 0 8px 20px rgba(124, 58, 237, 0.2);
}

.register-modal-confirm:hover {
  transform: translateY(-2px);
  box-shadow: 0 12px 30px rgba(124, 58, 237, 0.25);
}

.register-modal-confirm:disabled {
  opacity: 0.6;
  cursor: not-allowed;
  transform: none;
  box-shadow: 0 8px 20px rgba(124, 58, 237, 0.2);
}

.loading-spinner-small {
  display: inline-block;
  width: 16px;
  height: 16px;
  border: 2px solid rgba(255, 255, 255, 0.3);
  border-radius: 50%;
  border-top-color: white;
  animation: spin 1s ease-in-out infinite;
  vertical-align: middle;
  margin-right: 8px;
}
    </style>
</head>

<body>
@php
    // Ensure $myRegsRoute and $registrationCount are defined before use in the navbar
    use Illuminate\Support\Facades\Route;
    use Illuminate\Support\Facades\Auth;

    // Resolve the "my registrations" route gracefully (try several common names)
    if (Route::has('registrations.my')) {
        $myRegsRoute = route('registrations.my');
    } elseif (Route::has('user.registrations')) {
        $myRegsRoute = route('user.registrations');
    } elseif (Route::has('my.registrations')) {
        $myRegsRoute = route('my.registrations');
    } else {
        // fallback: a sensible default URL — create a route or controller for this if missing
        $myRegsRoute = url('/my-registrations');
    }

    // Defensive registration count for current user
    $registrationCount = 0;
    if (Auth::check()) {
        try {
            $u = Auth::user();
            if (method_exists($u, 'registrations')) {
                $registrationCount = $u->registrations()->count();
            } else {
                $registrationCount = \App\Models\Registration::where('user_id', $u->id)->count();
            }
        } catch (\Throwable $e) {
            $registrationCount = 0;
        }
    }
@endphp
<nav class="navbar">
    <div class="container d-flex justify-content-between align-items-center">
        <a class="navbar-brand" href="/">Event <span>Planner</span></a>

        @auth
            @php
                // Compute avatar URL robustly:
                $avatarUrl = null;
                $user = Auth::user();

                if (!empty($user->profile_image)) {
                    if (\Illuminate\Support\Str::startsWith($user->profile_image, ['http://', 'https://'])) {
                        $avatarUrl = $user->profile_image;
                    } else {
                        $avatarUrl = asset('storage/' . ltrim($user->profile_image, '/'));
                    }
                } elseif (!empty($user->avatar_url) && \Illuminate\Support\Str::startsWith($user->avatar_url, ['http://','https://'])) {
                    $avatarUrl = $user->avatar_url;
                } elseif (!empty($user->avatar)) {
                    $avatarUrl = \Illuminate\Support\Str::startsWith($user->avatar, ['http://','https://']) ? $user->avatar : asset('storage/' . ltrim($user->avatar, '/'));
                } else {
                    $avatarUrl = 'https://ui-avatars.com/api/?name=' . urlencode($user->name) . '&background=ffffff&color=000000';
                }
            @endphp

            <div class="d-flex align-items-center gap-4">
                @if(Auth::user()->role === 'admin')
                    @php $hasAdminRoutes = Route::has('admin.dashboard'); @endphp
                    @if($hasAdminRoutes)
                    
                        <a href="{{ route('admin.dashboard') }}" class="nav-link">Dashboard</a>
                        <a href="{{ route('admin.categories.index') }}" class="nav-link">Categories</a>
                        <a href="{{ route('admin.events.index') }}" class="nav-link">Events</a>
                        <a href="{{ route('admin.registrations.index') }}" class="nav-link">Registrations</a>
                        <a href="{{ route('admin.messages.index') }}" class="nav-link">Messages</a>
                        <a href="{{ route('admin.reviews.index') }}" class="nav-link">Avis</a>
                    @else
                        <a href="/admin/dashboard" class="nav-link">Dashboard</a>
                        <a href="/admin/events" class="nav-link">Events</a>
                    @endif
                @else 
                <a href="{{ route('home') }}" class="nav-link me-3 {{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
                <a href="{{ $myRegsRoute }}" class="nav-link">
                  inscriptions
                  @if($registrationCount > 0)
                    <span class="badge-registration ms-2">{{ $registrationCount }}</span>
                  @endif
                </a>
                <a href="{{ route('messages.mine') }}" class="nav-link">Messages</a>
                @endif

                <div class="position-relative d-inline-block text-start" x-data="{ open: false }">
                    <button @click="open = !open" type="button" class="user-btn" aria-expanded="false" aria-haspopup="true">
                        <img src="{{ $avatarUrl }}" alt="Avatar" class="user-avatar">
                        <div class="d-none d-md-block">
                            <p class="user-name mb-0">{{ Auth::user()->name }}</p>
                            <p class="user-email mb-0">{{ Auth::user()->email }}</p>
                        </div>
                        <div class="d-md-none text-muted small">{{ Auth::user()->name }}</div>
                        <i class="fas fa-caret-down ms-2 text-muted"></i>
                    </button>

                    <div x-show="open" @click.away="open = false" x-transition class="position-absolute end-0 mt-2 user-dropdown" style="display:none; z-index:1100;">
                        <div class="dropdown-header d-flex align-items-center gap-2">
                            <img src="{{ $avatarUrl }}" alt="Avatar" style="width:44px;height:44px;border-radius:50%;object-fit:cover;">
                            <div>
                                <div style="font-weight:700;color:#0f172a;">{{ Auth::user()->name }}</div>
                                <div style="font-size:0.85rem;color:#6b7280;">{{ Auth::user()->email }}</div>
                            </div>
                        </div>

                        @if(Route::has('profile.show'))
                            <a href="{{ route('profile.show') }}"><i class="fas fa-user me-2"></i>Profile</a>
                        @else
                            <a href="#"><i class="fas fa-user me-2"></i>Profile</a>
                        @endif

                        @if(Auth::user()->role === 'admin' && Route::has('admin.users.index'))
                            <a href="{{ route('admin.users.index') }}"><i class="fas fa-users me-2"></i>Manage Users</a>
                        @endif

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-100 text-start border-0 bg-transparent" style="padding:10px 12px;">
                                <i class="fas fa-sign-out-alt me-2"></i>Logout
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @else
            <div class="user-profile">
                <a href="{{ route('login') }}" class="me-3 text-decoration-none text-dark fw-semibold">Login</a>
                <a href="{{ route('register') }}" class="nav-btn">Signup</a>
            </div>
        @endauth
    </div>
</nav>

@php
    use App\Models\Event;
    use App\Models\Category;
    use App\Models\Registration;

    // Récupérer les paramètres de recherche
    $search = request('search');
    $categoryFilter = request('category');

    // Initialiser les requêtes de base
    $featuredQuery = Event::where('is_active', true);
    $additionalQuery = Event::where('is_active', true);
    $totalQuery = Event::where('is_active', true);

    // Appliquer les filtres aux requêtes si des paramètres sont présents
    if (!empty($search) || !empty($categoryFilter)) {
        // Si recherche ou filtre est appliqué, on applique les filtres à toutes les requêtes
        if (!empty($search)) {
            $featuredQuery->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('place', 'like', "%{$search}%");
            });
            
            $additionalQuery->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('place', 'like', "%{$search}%");
            });
            
            $totalQuery->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('place', 'like', "%{$search}%");
            });
        }

        if (!empty($categoryFilter)) {
            $featuredQuery->where('category_id', $categoryFilter);
            $additionalQuery->where('category_id', $categoryFilter);
            $totalQuery->where('category_id', $categoryFilter);
        }
        
        // Pour les invités, utiliser la même logique
        $eventsQuery = Event::where('is_active', true);
        
        if (!empty($search)) {
            $eventsQuery->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('place', 'like', "%{$search}%");
            });
        }
        
        if (!empty($categoryFilter)) {
            $eventsQuery->where('category_id', $categoryFilter);
        }
        
        $events = $eventsQuery->orderBy('start_date','asc')->paginate(9)->withQueryString();
    } else {
        // Si pas de filtre, utiliser la logique normale
        $eventsQuery = Event::where('is_active', true);
        $events = $eventsQuery->orderBy('start_date','asc')->paginate(9)->withQueryString();
    }

    // Récupérer les catégories
    $categories = $categories ?? Category::orderBy('name')->get();
    
    // Récupérer les événements principaux (avec filtres appliqués si nécessaire)
    $featuredEvents = $featuredQuery->orderBy('start_date','asc')->limit(6)->get();
    
    // Récupérer les IDs des événements principaux pour exclure des événements supplémentaires
    $featuredIds = $featuredEvents->pluck('id')->toArray();
    
    // Récupérer les événements supplémentaires (avec filtres appliqués si nécessaire)
    if (!empty($featuredIds)) {
        $additionalQuery->whereNotIn('id', $featuredIds);
    }
    
    $additionalEvents = $additionalQuery->orderBy('start_date','asc')->limit(6)->get();
    
    // Compter le total des événements (avec filtres appliqués si nécessaire)
    $totalEventsCount = $totalQuery->count();
    $remainingEventsCount = $totalEventsCount - $featuredEvents->count();
    
    $isUserRegistered = static function ($eventId, $userId = null) {
        if (!$userId) {
            $userId = Auth::id();
        }
        if (!$userId) {
            return false;
        }
        
        return Registration::where('event_id', $eventId)
            ->where('user_id', $userId)
            ->exists();
    };
    
    $getAvailablePlaces = static function ($event) {
        if (isset($event->capacity) && $event->capacity > 0) {
            $registeredCount = Registration::where('event_id', $event->id)->count();
            return max(0, $event->capacity - $registeredCount);
        }
        return null;
    };
@endphp

<div class="page-content">

    <!-- GUEST VIEW -->
    @guest
        <section class="hero">
            <h1>MADE FOR THOSE<br>WHO DO</h1>
        </section>

        <section class="events">
            <div class="container">
                <div class="filters">
                    <h2 class="events-title">Upcoming <span>Events</span></h2>
                    <div class="filters-right">
                        <form method="GET" action="{{ route('home') }}" class="d-flex align-items-center" style="gap:.8rem;">
                            <div class="search-container" style="width:300px;">
                                <i class="search-icon fas fa-search"></i>
                                <input name="search" type="text" placeholder="Search events..." value="{{ request('search') }}">
                            </div>

                            <select name="category" class="form-select" style="height:42px;border-radius:8px;">
                                <option value="">All categories</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                                        {{ $cat->name }}
                                    </option>
                                @endforeach
                            </select>

                            <button type="submit" class="btn btn-primary" style="background:#6366f1;border:none;padding:.4rem .9rem;border-radius:8px;">Search</button>
                            @if(request()->has('search') || request()->has('category'))
                                <a href="{{ route('home') }}" class="btn btn-outline-secondary" style="margin-left:6px;">Reset</a>
                            @endif
                        </form>
                    </div>
                </div>

                @if($events->count())
                <div class="row g-4">
                    @foreach($events as $event)
                    @php
                        $isRegistered = false;
                        $available = $getAvailablePlaces($event);
                    @endphp
                    <div class="col-md-4">
                        <div class="event-card">
                            <img src="{{ $event->image ? asset('storage/'.$event->image) : 'https://images.unsplash.com/photo-1501281668745-f7f57925c3b4?auto=format&fit=crop&q=80' }}" alt="Event image">
                            <div class="event-body">
                                <h5>{{ \Illuminate\Support\Str::limit($event->title, 70) }}</h5>
                                <div class="meta">📍 {{ $event->place ?: 'Online' }}</div>
                                <div class="meta">📅 {{ $event->start_date ? \Carbon\Carbon::parse($event->start_date)->format('d M Y, H:i') : 'TBD' }}</div>
                                <div class="d-flex justify-content-between align-items-center mt-2">
                                    <span class="price">
                                        @if($event->is_free)
                                            Gratuit
                                        @elseif($event->price && $event->price > 0)
                                            {{ number_format($event->price, 2, ',', ' ') }} TND
                                        @else
                                            —
                                        @endif
                                    </span>
                                    <span class="badge">{{ $event->is_free ? 'FREE' : 'PAID' }}</span>
                                </div>

                                <!-- Buttons: Voir plus + Toggle register/unregister (AJAX) -->
                                <div class="mt-3 d-flex justify-content-between align-items-center btn-group-between">
                                  <a href="{{ route('events.show', $event) }}" class="btn-event">Voir plus</a>

                                  @auth
                                    @php 
                                        $isRegistered = $isUserRegistered($event->id, auth()->id());
                                    @endphp
                                    <button
                                      type="button"
                                      class="btn-register js-toggle-register"
                                      data-event-id="{{ $event->id }}"
                                      data-registered="{{ $isRegistered ? '1' : '0' }}"
                                      data-register-url="{{ route('events.register', $event) }}"
                                      data-unregister-url="{{ route('events.unregister', $event) }}"
                                      aria-pressed="{{ $isRegistered ? 'true' : 'false' }}"
                                    >
                                      {{ $isRegistered ? "Se désinscrire" : "S'inscrire" }}
                                    </button>
                                  @else
                                    <a href="{{ route('login') }}" class="btn-register">Se connecter pour s'inscrire</a>
                                  @endauth
                                </div>

                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                <div class="d-flex justify-content-center mt-4">
                    {{ $events->links() }}
                </div>
                @else
                    <div class="text-center py-6 text-gray-500">
                        @if(request()->has('search') || request()->has('category'))
                            No events found matching your search criteria.
                            <br>
                            <a href="{{ route('home') }}" class="btn btn-outline-primary mt-3">View all events</a>
                        @else
                            No events available at the moment.
                        @endif
                    </div>
                @endif
            </div>
        </section>
    @endguest


    <!-- AUTHENTICATED VIEW -->
    @auth
        <div class="container">
            <div class="row mt-5">
                <div class="event-banner">
                    <a href="/" class="btn-back"><i class="fas fa-chevron-left"></i> Back</a>
                    <h1>MADE FOR THOSE<br>WHO DO</h1>
                    <p>Join Amazing Events</p>
                    <div class="col-md-5 description-text text-white-50 mb-3">
                        Discover and explore the best events happening around you. Connect with people who share your interests.
                    </div>

                    @if(!(Auth::user()->role === 'admin'))
                        <!-- Bouton S'inscrire dans la bannière -->
                        @if($featuredEvents->count() > 0)
                            <!-- Utiliser le premier événement disponible -->
                            @php
                                $firstEvent = $featuredEvents->first();
                            @endphp
                            <button 
                                class="btn-book js-toggle-register"
                                data-event-id="{{ $firstEvent->id }}"
                                data-registered="{{ $isUserRegistered($firstEvent->id) ? '1' : '0' }}"
                                data-register-url="{{ route('events.register', $firstEvent) }}"
                                data-unregister-url="{{ route('events.unregister', $firstEvent) }}"
                                aria-pressed="{{ $isUserRegistered($firstEvent->id) ? 'true' : 'false' }}"
                            >
                                {{ $isUserRegistered($firstEvent->id) ? "Se désinscrire" : "S'inscrire" }}
                            </button>
                        @else
                            <!-- Si aucun événement, rediriger vers la liste -->
                            <a href="#featuredEventsContainer" class="btn-book">
                                Voir les événements
                            </a>
                        @endif
                    @endif
                </div>

                <div class="col-md-7">
                    <h4 class="info-label text-dark">About Event Planner</h4>
                    <p class="description-text">
                        Event Planner is your ultimate platform for discovering, creating, and managing events. Whether you're looking for professional conferences, networking events, music festivals, or community gatherings, we have something for everyone.
                    </p>
                    <p class="description-text">
                        Connect with like-minded people, expand your network, and create memorable experiences. Our platform makes it easy to find events that match your interests and attend them with just a few clicks.
                    </p>
                </div>

                <div class="col-md-5 ps-md-5">
                    <div class="mb-4">
                        <h4 class="info-label text-dark">Why Join Us</h4>
                        <div class="mb-1"><i class="fas fa-check" style="color: #6366f1;"></i> Easy Event Discovery</div>
                        <div class="mb-1"><i class="fas fa-check" style="color: #6366f1;"></i> Secure Registration</div>
                        <div><i class="fas fa-check" style="color: #6366f1;"></i> Community Networking</div>
                    </div>
                    <div>
                        <h4 class="info-label text-dark">Quick Stats</h4>
                        <div>Total Events: <span class="info-value">{{ $totalEventsCount }} Events</span></div>
                        @if($remainingEventsCount > 0)
                        <div>More Events Available: <span class="info-value">{{ $remainingEventsCount }} Events</span></div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="my-5"></div>

            <div class="filters mb-6">
                <h2 class="events-title">Upcoming <span>Events</span></h2>
                <div class="filters-right">
                    <form method="GET" action="{{ route('home') }}" class="d-flex align-items-center" style="gap:.8rem;">
                        <div class="search-container" style="width:300px;">
                            <i class="search-icon fas fa-search"></i>
                            <input name="search" type="text" placeholder="Search events..." value="{{ request('search') }}" class="form-control">
                        </div>

                        <select name="category" class="form-select" style="height:42px;border-radius:8px;">
                            <option value="">All categories</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->name }}
                                </option>
                            @endforeach
                        </select>

                        <button type="submit" class="btn btn-primary" style="background:#6366f1;border:none;padding:.4rem .9rem;border-radius:8px;">Search</button>
                        @if(request()->has('search') || request()->has('category'))
                            <a href="{{ route('home') }}" class="btn btn-outline-secondary" style="margin-left:6px;">Reset</a>
                        @endif
                    </form>
                </div>
            </div>

            @if($featuredEvents->count() > 0)
            <div class="row g-4" id="featuredEventsContainer">
                @foreach($featuredEvents as $event)
                @php
                  $isRegistered = $isUserRegistered($event->id);
                  $available = $getAvailablePlaces($event);
                @endphp
                 <div class="col-md-4 col-lg-4">
                    <div class="card card-event position-relative">
                        <span class="badge bg-white text-dark badge-type shadow-sm">{{ $event->is_free ? 'FREE' : 'PAID' }}</span>
                        <img src="{{ $event->image ? asset('storage/'.$event->image) : 'https://images.unsplash.com/photo-1501281668745-f7f57925c3b4?auto=format&fit=crop&q=80' }}" class="card-img-top" alt="Event image">
                        <div class="card-body">
                            <h6>{{ \Illuminate\Support\Str::limit($event->title, 120) }}</h6>
                            <div class="text-primary small fw-bold mb-1">{{ $event->start_date ? \Carbon\Carbon::parse($event->start_date)->format('d M Y, H:i') : 'TBD' }}</div>
                            <div class="text-muted small">{{ $event->place ?: 'ONLINE EVENT' }}</div>

                            <!-- Boutons : Voir plus + Toggle Register -->
                            <div class="mt-3 d-flex justify-content-between align-items-center btn-group-between">
                              {{-- Hide action buttons for admins --}}
                              @if(!(Auth::check() && Auth::user()->role === 'admin'))
                                <a href="{{ route('events.show', $event) }}" class="btn-event">Voir plus</a>

                                @auth
                                  <button
                                    type="button"
                                    class="btn-register js-toggle-register"
                                    data-event-id="{{ $event->id }}"
                                    data-registered="{{ $isRegistered ? '1' : '0' }}"
                                    data-available="{{ $available !== null ? $available : '' }}"
                                    data-register-url="{{ route('events.register', $event) }}"
                                    data-unregister-url="{{ route('events.unregister', $event) }}"
                                    aria-pressed="{{ $isRegistered ? 'true' : 'false' }}"
                                  >
                                    {{ $isRegistered ? "Se désinscrire" : "S'inscrire" }}
                                  </button>
                                @else
                                  <a href="{{ route('login') }}" class="btn-register">Se connecter pour s'inscrire</a>
                                @endauth
                              @endif
                            </div>

                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <div class="text-center py-6 text-gray-500">
                @if(request()->has('search') || request()->has('category'))
                    No events found matching your search criteria.
                    <br>
                    <a href="{{ route('home') }}" class="btn btn-outline-primary mt-3">View all events</a>
                @else
                    No upcoming events at the moment. Check back later!
                @endif
            </div>
            @endif

            <!-- Container pour les événements supplémentaires (préchargés mais cachés) -->
            @if($additionalEvents->count() > 0)
            <div id="additionalEventsContainer" class="mt-5" style="display: none;">
                <div class="row g-4" id="additionalEventsRow">
                    @foreach($additionalEvents as $event)
                    @php
                      $isRegistered = $isUserRegistered($event->id);
                      $available = $getAvailablePlaces($event);
                    @endphp
                    <div class="col-md-4 col-lg-4">
                        <div class="card card-event position-relative">
                            <span class="badge bg-white text-dark badge-type shadow-sm">{{ $event->is_free ? 'FREE' : 'PAID' }}</span>
                            <img src="{{ $event->image ? asset('storage/'.$event->image) : 'https://images.unsplash.com/photo-1501281668745-f7f57925c3b4?auto=format&fit=crop&q=80' }}" class="card-img-top" alt="Event image">
                            <div class="card-body">
                                <h6>{{ \Illuminate\Support\Str::limit($event->title, 120) }}</h6>
                                <div class="text-primary small fw-bold mb-1">{{ $event->start_date ? \Carbon\Carbon::parse($event->start_date)->format('d M Y, H:i') : 'TBD' }}</div>
                                <div class="text-muted small">{{ $event->place ?: 'ONLINE EVENT' }}</div>

                                <!-- Boutons : Voir plus + Toggle Register -->
                                <div class="mt-3 d-flex justify-content-between align-items-center btn-group-between">
                                  @if(!(Auth::check() && Auth::user()->role === 'admin'))
                                    <a href="{{ route('events.show', $event) }}" class="btn-event">Voir plus</a>

                                    @auth
                                      <button
                                        type="button"
                                        class="btn-register js-toggle-register"
                                        data-event-id="{{ $event->id }}"
                                        data-registered="{{ $isRegistered ? '1' : '0' }}"
                                        data-available="{{ $available !== null ? $available : '' }}"
                                        data-register-url="{{ route('events.register', $event) }}"
                                        data-unregister-url="{{ route('events.unregister', $event) }}"
                                        aria-pressed="{{ $isRegistered ? 'true' : 'false' }}"
                                      >
                                        {{ $isRegistered ? "Se désinscrire" : "S'inscrire" }}
                                      </button>
                                    @else
                                      <a href="{{ route('login') }}" class="btn-register">Se connecter pour s'inscrire</a>
                                    @endauth
                                  @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Boutons de contrôle -->
            <div class="text-center mt-5" id="eventsControls">
                @if($additionalEvents->count() > 0)
                <button id="viewMoreDetailsBtn" class="btn-view-more-details pulse">
                    Voir plus de détails 
                    <span class="events-count-badge">+{{ $additionalEvents->count() }} événements</span>
                    <i class="fas fa-arrow-down ms-2"></i>
                </button>
                @endif
                
                <button id="showLessBtn" class="btn-show-less" style="display: none;">
                    Réduire <i class="fas fa-arrow-up ms-2"></i>
                </button>
            </div>
        </div>
    @endauth

</div> <!-- /.page-content -->

@unless(auth()->check() && auth()->user()->role === 'admin')
<section class="user-feedback-section py-5" id="users-feedback">
    <div class="container">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">
            <div>
                <h2 class="h2 fw-bold mb-2">Users feedback — avis des utilisateurs</h2>
                <p class="text-secondary mb-0">Découvrez les évaluations de l’application et des événements.</p>
            </div>
            <a class="btn feedback-action-button" href="{{ route('reviews.index') }}">Voir tous les avis</a>
        </div>

        @if(session('success'))
            <div class="alert alert-success" role="status">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>
        @endif

        @auth
            <div class="card review-card mb-4">
                <div class="card-body p-4">
                    <h3 class="h5 fw-bold mb-3">Donner votre avis</h3>
                    <form method="POST" action="{{ route('reviews.store') }}" class="row g-3">
                        @csrf
                        <div class="col-12 col-md-5">
                            <label class="form-label fw-semibold" for="review-target">Que souhaitez-vous évaluer ?</label>
                            <select class="form-select" id="review-target" name="target" required>
                                <option value="application" @selected(old('target', 'application') === 'application')>L’application</option>
                                <option value="event" @selected(old('target') === 'event')>Un événement</option>
                            </select>
                        </div>
                        <div class="col-12 col-md-7" id="review-event-field" hidden>
                            <label class="form-label fw-semibold" for="review-event">Événement</label>
                            <select class="form-select" id="review-event" name="event_id" disabled>
                                <option value="">Choisir un événement</option>
                                @foreach($reviewEvents as $reviewEvent)
                                    <option value="{{ $reviewEvent->id }}" @selected(old('event_id') == $reviewEvent->id)>
                                        {{ $reviewEvent->title }}
                                    </option>
                                @endforeach
                            </select>
                            @error('event_id')<p class="small text-danger mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div class="col-12">
                            <fieldset>
                                <legend class="form-label fw-semibold">Votre note</legend>
                                <div class="review-input-stars" role="radiogroup" aria-label="Note de 1 à 5 étoiles">
                                    @for($star = 5; $star >= 1; $star--)
                                        <input id="review-rating-{{ $star }}" name="rating" type="radio" value="{{ $star }}" required @checked(old('rating') == $star)>
                                        <label for="review-rating-{{ $star }}" title="{{ $star }} sur 5">
                                            <i class="fas fa-star" aria-hidden="true"></i>
                                            <span class="visually-hidden">{{ $star }} sur 5</span>
                                        </label>
                                    @endfor
                                </div>
                                @error('rating')<p class="small text-danger mt-1">{{ $message }}</p>@enderror
                            </fieldset>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold" for="review-message">Votre commentaire</label>
                            <textarea class="form-control" id="review-message" name="message" rows="3" maxlength="3000" required>{{ old('message') }}</textarea>
                            @error('message')<p class="small text-danger mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div class="col-12">
                            <button class="btn feedback-action-button" type="submit">Publier mon avis</button>
                        </div>
                    </form>
                </div>
            </div>
        @else
            <div class="alert alert-info">
                Les avis sont visibles par tous. <a href="{{ route('login') }}">Connectez-vous</a> ou
                <a href="{{ route('register') }}">créez un compte</a> pour publier le vôtre.
            </div>
        @endauth

        <div class="row g-3">
            @forelse($userReviews as $review)
                <div class="col-12 col-md-6 col-lg-4">
                    <article class="card review-card h-100">
                        <div class="card-body">
                            <div class="small fw-semibold text-primary">
                                @if($review->type === \App\Models\UserMessage::TYPE_EVENT_REVIEW)
                                    Événement : {{ $review->event?->title ?? 'événement supprimé' }}
                                @else
                                    Application
                                @endif
                            </div>
                            <div class="review-display-stars my-2" role="img" aria-label="{{ $review->rating }} sur 5 étoiles">
                                @for($star = 1; $star <= 5; $star++)
                                    <i class="fa{{ $star <= $review->rating ? 's' : 'r' }} fa-star" aria-hidden="true"></i>
                                @endfor
                            </div>
                            <p class="mb-3 text-break" style="white-space:pre-wrap">{{ $review->message }}</p>
                            <p class="small text-secondary mb-0">
                                {{ $review->user?->name ?? 'Utilisateur' }} · {{ $review->created_at->format('d/m/Y') }}
                            </p>
                        </div>
                    </article>
                </div>
            @empty
                <div class="col-12">
                    <p class="text-center text-secondary py-3 mb-0">Aucun avis visible pour le moment.</p>
                </div>
            @endforelse
        </div>
    </div>
</section>

<script>
    const reviewTarget = document.getElementById('review-target');
    const reviewEventField = document.getElementById('review-event-field');
    const reviewEventSelect = document.getElementById('review-event');

    if (reviewTarget && reviewEventField && reviewEventSelect) {
        const updateReviewTarget = function () {
            const eventReview = reviewTarget.value === 'event';
            reviewEventField.hidden = !eventReview;
            reviewEventSelect.disabled = !eventReview;
            reviewEventSelect.required = eventReview;
        };

        reviewTarget.addEventListener('change', updateReviewTarget);
        updateReviewTarget();
    }
</script>
@endunless

<footer class="mt-8">
    <div class="text-center py-6">
        <a class="navbar-brand" href="/">Event <span style="color:#7c3aed">Planner</span></h4>
        <div class="subscribe-form my-3 d-flex justify-content-center gap-2">
            <input type="email" placeholder="Enter your email" class="form-control" style="max-width:320px;">
            <button class="btn btn-primary">Subscribe</button>
        </div>
        <div class="small text-muted">Non copyrighted © 2025 Event Planner</div>
    </div>
</footer>

<!-- Modal d'inscription simplifiée -->
<div id="registerModal" class="register-modal">
    <div class="register-modal-content">
        <div class="register-modal-header">
            <h3>S'inscrire à l'événement</h3>
        </div>
        
        <div class="register-modal-body">
            <div class="register-modal-actions">
                <button id="cancelRegisterBtn" class="register-modal-btn register-modal-cancel">
                    Cancel
                </button>
                <button id="confirmRegisterBtn" class="register-modal-btn register-modal-confirm">
                    S'inscrire
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Alpine.js (kept for dropdowns) -->
<script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

<script>
// Variables globales
let currentEventData = {
    registerUrl: null,
    btnElement: null
};

// Fonctions pour la modale
function openRegisterModal(btn) {
    const modal = document.getElementById('registerModal');
    
    // Stocker les données du bouton
    currentEventData.registerUrl = btn.dataset.registerUrl;
    currentEventData.btnElement = btn;
    
    // Réinitialiser le bouton de confirmation
    const confirmBtn = document.getElementById('confirmRegisterBtn');
    confirmBtn.disabled = false;
    confirmBtn.innerHTML = 'S\'inscrire';
    
    // Ouvrir la modale
    modal.classList.add('active');
    document.body.style.overflow = 'hidden';
}

function closeRegisterModal() {
    const modal = document.getElementById('registerModal');
    modal.classList.remove('active');
    document.body.style.overflow = '';
    // Réinitialiser currentEventData
    currentEventData = {
        registerUrl: null,
        btnElement: null
    };
}

async function confirmRegistration() {
    // Vérifier que currentEventData existe
    if (!currentEventData || !currentEventData.registerUrl) {
        alert('Erreur: données d\'événement non disponibles');
        closeRegisterModal();
        return;
    }

    const confirmBtn = document.getElementById('confirmRegisterBtn');
    const originalText = confirmBtn.innerHTML;
    
    // Afficher l'animation de chargement
    confirmBtn.innerHTML = '<span class="loading-spinner-small"></span> Traitement...';
    confirmBtn.disabled = true;

    try {
        // Utiliser la logique AJAX pour l'inscription
        const url = currentEventData.registerUrl;
        const data = {};
        
        const resp = await postForm(url, data);

        if (!resp.ok) {
            const errorData = await resp.json().catch(() => ({}));
            throw new Error(errorData.message || 'Erreur lors de l\'inscription');
        }

        // Mettre à jour le bouton dans l'interface si btnElement existe
        if (currentEventData.btnElement) {
            currentEventData.btnElement.textContent = "Se désinscrire";
            currentEventData.btnElement.dataset.registered = '1';
            currentEventData.btnElement.setAttribute('aria-pressed', 'true');
        }
        
        // Fermer la modale
        closeRegisterModal();
        
        // Afficher une alerte de succès
        alert('Inscription confirmée avec succès !');

    } catch (err) {
        console.error(err);
        confirmBtn.innerHTML = originalText;
        confirmBtn.disabled = false;
        alert(err.message || 'Erreur lors de l\'inscription. Veuillez réessayer.');
    }
}

// Fonction pour la désinscription
async function handleUnregister(btn) {
    if (!btn) return;
    
    if (!confirm('Voulez-vous vraiment vous désinscrire de cet événement ?')) {
        return;
    }

    const url = btn.dataset.unregisterUrl || btn.dataset.registerUrl;
    
    if (!url) {
        alert('URL de désinscription non disponible');
        return;
    }
    
    btn.disabled = true;
    const originalText = btn.textContent;
    btn.textContent = 'Traitement...';

    try {
        const data = {};
        const resp = await postForm(url, data);

        if (resp.ok) {
            btn.textContent = "S'inscrire";
            btn.dataset.registered = '0';
            btn.setAttribute('aria-pressed', 'false');
            alert('Désinscription effectuée avec succès');
        } else {
            const errorData = await resp.json().catch(() => ({}));
            throw new Error(errorData.message || 'Erreur lors de la désinscription');
        }
    } catch (err) {
        console.error(err);
        alert(err.message || 'Erreur lors de la désinscription');
    } finally {
        btn.disabled = false;
    }
}

document.addEventListener('DOMContentLoaded', function () {
  // Robust CSRF token lookup: prefer meta tag, fallback to XSRF-TOKEN cookie
  function getCookie(name) {
    const match = document.cookie.match('(^|;)\\s*' + name + '\\s*=\\s*([^;]+)');
    return match ? decodeURIComponent(match[2]) : null;
  }

  const metaEl = document.querySelector('meta[name="csrf-token"]');
  let csrfToken = metaEl?.getAttribute('content') || getCookie('XSRF-TOKEN');

  if (!csrfToken) {
    console.warn('CSRF token not found in meta tag nor XSRF-TOKEN cookie. AJAX register/unregister requests will fail.');
  }

  // helper to include CSRF in fetch calls and set headers
  window.postForm = async function(url, dataObj = {}) {
    if (csrfToken) dataObj._token = csrfToken;

    const body = new URLSearchParams(dataObj).toString();

    const headers = {
      'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8',
      'X-Requested-With': 'XMLHttpRequest',
      'Accept': 'application/json'
    };

    if (csrfToken) {
      headers['X-CSRF-TOKEN'] = csrfToken;
      headers['X-XSRF-TOKEN'] = csrfToken;
    }

    return fetch(url, {
      method: 'POST',
      credentials: 'same-origin',
      headers,
      body
    });
  };

  // Gérer le clic sur tous les boutons d'inscription (cartes ET bannière)
  document.body.addEventListener('click', async function (e) {
    const btn = e.target.closest('.js-toggle-register');
    if (!btn) return;

    e.preventDefault();
    
    // Si c'est déjà inscrit, déclencher la désinscription
    const wasRegistered = btn.dataset.registered === '1';
    if (wasRegistered) {
        // Appeler la fonction de désinscription
        await handleUnregister(btn);
        return;
    }

    // Ouvrir la modale avec le bouton
    openRegisterModal(btn);
  });

  // Gestion des boutons de la modale
  const cancelBtn = document.getElementById('cancelRegisterBtn');
  const confirmBtn = document.getElementById('confirmRegisterBtn');
  
  if (cancelBtn) {
    cancelBtn.addEventListener('click', closeRegisterModal);
  }
  
  if (confirmBtn) {
    confirmBtn.addEventListener('click', confirmRegistration);
  }

  // Fermer la modale en cliquant sur l'overlay
  const modal = document.getElementById('registerModal');
  if (modal) {
    modal.addEventListener('click', function(e) {
      if (e.target === this) {
        closeRegisterModal();
      }
    });
  }

  // Fermer la modale avec la touche ESC
  document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
      closeRegisterModal();
    }
  });

  // Gestion du bouton "Voir plus de détails" - SIMPLIFIÉ
  const viewMoreBtn = document.getElementById('viewMoreDetailsBtn');
  const showLessBtn = document.getElementById('showLessBtn');
  const additionalEventsContainer = document.getElementById('additionalEventsContainer');

  if (viewMoreBtn && additionalEventsContainer) {
    viewMoreBtn.addEventListener('click', function() {
      // Afficher les événements supplémentaires avec animation
      additionalEventsContainer.style.display = 'block';
      
      // Ajouter l'animation de fondu aux cartes
      setTimeout(() => {
        const cards = additionalEventsContainer.querySelectorAll('.card-event');
        cards.forEach((card, index) => {
          card.classList.add('fade-in');
          card.style.animationDelay = `${index * 0.1}s`;
        });
      }, 100);
      
      // Changer les boutons
      viewMoreBtn.style.display = 'none';
      showLessBtn.style.display = 'inline-flex';
      
      // Scroll vers les nouveaux événements
      additionalEventsContainer.scrollIntoView({ 
        behavior: 'smooth', 
        block: 'start' 
      });
    });
  }

  if (showLessBtn && additionalEventsContainer) {
    showLessBtn.addEventListener('click', function() {
      // Masquer les événements supplémentaires
      additionalEventsContainer.style.display = 'none';
      
      // Changer les boutons
      viewMoreBtn.style.display = 'inline-flex';
      showLessBtn.style.display = 'none';
      
      // Scroll vers le haut des événements
      const featuredContainer = document.getElementById('featuredEventsContainer');
      if (featuredContainer) {
        featuredContainer.scrollIntoView({ 
          behavior: 'smooth', 
          block: 'start' 
        });
      }
    });
  }
});
</script>


</body>
</html>