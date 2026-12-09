<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font -->
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
      @media (max-width: 767.98px) {
        .navbar .container { flex-wrap: wrap; justify-content: flex-start !important; gap: .75rem; }
        .navbar .container > .d-flex { flex-wrap: wrap; width: 100%; gap: .75rem !important; }
        .navbar .nav-link { white-space: normal; }
      }
    </style>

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

        
        /* ---------------------------
           User / dropdown simplified style (requested)
           - remove framed card
           - user avatar + name + email share same visual style
           - simple dropdown with Profile / Manage Users / Logout
           --------------------------- */
        .user-btn {
            display:flex;
            align-items:center;
            gap:10px;
            padding:6px 10px;
            border-radius:999px;
            background: transparent; /* no frame */
            border: none; /* remove border */
            box-shadow: none; /* remove shadow */
            transition: transform .12s ease, background .12s ease;
            cursor: pointer;
        }
        .user-btn:hover {
            transform: translateY(-2px);
            background: rgba(99,102,241,0.06); /* subtle violet hover */
        }
        .user-avatar {
            width:42px;
            height:42px;
            border-radius:50%;
            object-fit:cover;
            border: 2px solid #fff;
            box-shadow: 0 6px 18px rgba(15,23,42,0.06);
        }
        /* Make both name and email share same style as requested */
        .user-name,
        .user-email {
            font-weight:700;
            font-size:0.95rem;
            color:#0f172a;
            line-height:1;
            margin:0;
        }
        .user-email { font-size:0.85rem; opacity:0.75; } /* slightly smaller but same weight/color */

        /* Dropdown (minimal, no heavy card) */
        .user-dropdown {
            min-width:180px;
            border-radius:8px;
            overflow:hidden;
            background:#fff;
            border:1px solid rgba(15,23,42,0.04);
            box-shadow:0 8px 20px rgba(2,6,23,0.06);
        }
        .user-dropdown a,
        .user-dropdown form button {
            display:block;
            padding:10px 12px;
            text-decoration:none;
            color:#0f172a;
            font-weight:600;
            font-size:0.92rem;
            border-bottom:1px solid rgba(15,23,42,0.03);
        }
        .user-dropdown a:hover,
        .user-dropdown form button:hover {
            background: linear-gradient(90deg,#7c3aed10,#6366f110); /* soft violet hover */
            color:#5b21b6;
        }
        .user-dropdown a:last-child,
        .user-dropdown form button:last-child {
            border-bottom: none;
        }
        .user-dropdown .dropdown-header {
            padding:10px 12px;
            border-bottom:1px solid rgba(15,23,42,0.03);
        }
        .role-badge {
            display:inline-block;
            background: linear-gradient(90deg,#7c3aed,#6366f1);
            color:#fff;
            padding:2px 8px;
            border-radius:999px;
            font-size:0.7rem;
            font-weight:700;
            margin-left:6px;
        }

        /* small responsive clean-up */
        @media(max-width:576px){
            .user-name,.user-email{font-size:0.9rem;}
            .user-avatar{width:40px;height:40px;}
        }

        /* rest unchanged... (kept original page styles below) */
        .hero{
            height:420px;
            max-width:1400px;
            margin:2rem auto;
            background:
                linear-gradient(rgba(0,0,0,.65),rgba(0,0,0,.75)),
                url("https://images.unsplash.com/photo-1540575467063-178a50c2df87") center/cover;
            display:flex;
            align-items:center;
            justify-content:center;
            text-align:center;
        }
        .hero h1{
            color:#fff;
            font-weight:800;
            font-size:3rem;
            letter-spacing:2px;
        }
        /* ... rest of styles remain unchanged ... */


        /* EVENTS, CARDS, FOOTER etc kept as before */
        .events{padding:4rem 0;background:#fff;}
        .events-title{
            font-size:1.8rem;
            font-weight:800;
        }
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
        .btn-event{margin-top:.8rem;display:block;background:#6366f1;color:#fff;padding:.55rem;border-radius:6px;text-align:center;font-weight:600;text-decoration:none;}
        .load-more{margin:3rem auto 0;display:block;background:#6366f1;color:#fff;border:none;padding:.7rem 2.2rem;border-radius:6px;font-weight:600;}
        footer{background:#1e1b4b;color:#c7d2fe;padding:3rem 0 2rem;text-align:center;}
        footer a{color:#c7d2fe;margin:0 .8rem;text-decoration:none;}footer a:hover{color:#fff;}
        .subscribe-form{display:flex;gap:.7rem;justify-content:center;margin:1.5rem 0;}
        .subscribe-form input{width:260px;padding:12px 16px;border-radius:10px;border:none;}
        .subscribe-btn{background:#6366f1;color:#fff;border:none;padding:12px 22px;border-radius:10px;font-weight:600;}
        .search-container {flex: 1;min-width: 200px;position: relative;}
        .search-container input[type="text"] {width: 100%;padding: 0.75rem 1rem 0.75rem 2.8rem;border: 1px solid #cbd5e1;border-radius: 6px;font-size: 0.95rem;font-family: 'Figtree', sans-serif;background: white;}
        .search-icon {position: absolute;left: 1rem;top: 50%;transform: translateY(-50%);color: #94a3b8;pointer-events: none;}
        .event-banner {height: 450px;border-radius: 15px;margin: 2rem 0;background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), url('https://images.unsplash.com/photo-1533174072545-7a4b6ad7a6c3?auto=format&fit=crop&q=80') center/cover;display: flex;flex-direction: column;justify-content: center;padding: 0 4rem;color: white;position: relative;}
        .btn-back {position: absolute; top: 20px; left: 20px;background: #7c3aed; color: white; border: none;padding: 5px 15px; border-radius: 5px; font-size: 0.8rem;}
        .event-banner h1 { font-weight: 800; font-size: 3.5rem; margin: 0; }
        .event-banner p { font-size: 1.5rem; font-weight: 600; }
        .btn-book { background: #7c3aed; color: white; border: none; padding: 10px 30px; border-radius: 8px; font-weight: 600; width: fit-content; margin-top: 1rem; }
        .info-label { color: #64748b; font-weight: 700; font-size: 1.1rem; margin-bottom: 1rem; }
        .info-value { color: #6366f1; font-weight: 700; }
        .description-text { color: #64748b; line-height: 1.6; font-size: 0.95rem; }
        .section-title { font-weight: 800; margin: 3rem 0 2rem; }
        .card-event { border: none; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); overflow: hidden; }
        .card-event img { height: 160px; object-fit: cover; }
        .card-event h6 { font-weight: 700; font-size: 0.9rem; margin: 10px 0; }
        .badge-type { position: absolute; top: 10px; left: 10px; font-size: 0.6rem; }
        .logout-form { display: inline; }

        /* NEW: ensure visible space between events and footer */
        .page-content { padding-bottom: 6rem; } /* increases spacing before footer */
        @media(min-width:1200px) {
            .page-content { padding-bottom: 8rem; }
        }

        @media(max-width:576px){
            .filters{flex-direction:column;align-items:flex-start;}
            .subscribe-form{flex-direction:column;}
            .subscribe-form input{width:100%;}
            .event-banner {padding: 0 2rem;}
            .event-banner h1 {font-size: 2rem;}
            .page-content { padding-bottom: 5rem; }
        }
        body{
            font-family:'Figtree',sans-serif;
            background:#f8fafc;
            color:#0f172a;
        }
        /* NAVBAR and users styles (kept) ... */
        .user-btn { /* ... */ }
        .user-avatar {
            width:48px;
            height:48px;
            border-radius:50%;
            object-fit:cover;
            border: 2px solid #fff;
            box-shadow: 0 6px 18px rgba(15,23,42,0.08);
        }
        
        /* Dropdown card small responsive tweak */


.btn-logout { width:100%; display:inline-flex; align-items:center; justify-content:center; gap:8px; background: linear-gradient(90deg,#7c3aed,#6366f1); color:#fff; border:none; padding:8px 12px; border-radius:8px; font-weight:700; text-decoration:none; }
/* Violet hover pour les liens (texte + ligne animée) */
.nav-link,
nav a {
  position: relative;
  transition: color .18s ease;
}

/* underline animé (ligne violette) */
.nav-link::after,
nav a::after {
  content: "";
  position: absolute;
  left: 0;
  bottom: -6px; /* ajuster la distance sous le texte si besoin */
  height: 2px;
  width: 0;
  background: linear-gradient(90deg, #7c3aed, #6366f1);
  border-radius: 2px;
  transition: width .22s cubic-bezier(.2,.8,.2,1);
}

/* au survol, texte violet + ligne qui s'étend */
.nav-link:hover,
nav a:hover {
  color: #7c3aed !important;
}
.nav-link:hover::after,
nav a:hover::after,
.nav-link.active::after,
nav a.active::after {
  width: 100%;
}
/* Optionnel : rendre la ligne underline plus proche du texte sur petits écrans */
@media (max-width: 640px) {
  .nav-link::after,
  nav a::after { bottom: -4px; }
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
  line-height: 1;}
    </style>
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
        // Compute avatar URL robustly
        $avatarUrl = null;
        $user = Auth::user();

        if (!empty($user->profile_image)) {
            $avatarUrl = \Illuminate\Support\Str::startsWith($user->profile_image, ['http://','https://'])
                ? $user->profile_image
                : asset('storage/' . ltrim($user->profile_image,'/'));
        } elseif (!empty($user->avatar_url)) {
            $avatarUrl = \Illuminate\Support\Str::startsWith($user->avatar_url, ['http://','https://']) ? $user->avatar_url : $user->avatar_url;
        } elseif (!empty($user->avatar)) {
            $avatarUrl = \Illuminate\Support\Str::startsWith($user->avatar, ['http://','https://']) ? $user->avatar : asset('storage/' . ltrim($user->avatar,'/'));
        } else {
            $avatarUrl = 'https://ui-avatars.com/api/?name=' . urlencode($user->name) . '&background=ffffff&color=000000';
        }
      @endphp

      <div class="d-flex align-items-center gap-4">
        <!-- Admin links (if admin) -->
        @if(Auth::user()->role === 'admin')
          @php $hasAdminRoutes = Route::has('admin.dashboard'); @endphp
          @if($hasAdminRoutes)
          <a href="{{ route('home') }}" class="nav-link me-3 {{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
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
        <a href="{{ route('messages.mine') }}" class="nav-link">Mes messages</a>
        <!-- Mes inscriptions link (placed with main nav links, not inside the dropdown) -->
        <a href="{{ $myRegsRoute }}" class="nav-link d-flex align-items-center">
          <span>Inscriptions</span>
          @if($registrationCount > 0)
            <span class="badge-registration ms-2" aria-label="{{ $registrationCount }} inscriptions">{{ $registrationCount }}</span>
          @endif
        </a>
        @endif

        <!-- User profile button + minimal dropdown -->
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
        <a href="{{ route('home') }}#users-feedback" class="me-3 text-decoration-none text-dark fw-semibold">Avis</a>
        <a href="{{ route('login') }}" class="me-3 text-decoration-none text-dark fw-semibold">Login</a>
        <a href="{{ route('register') }}" class="nav-btn">Signup</a>
      </div>
    @endauth
  </div>
</nav>
<script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>