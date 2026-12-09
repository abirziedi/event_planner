<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Dashboard Admin - Event Planner</title>

  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <!-- Chart.js -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>

  <style>
    body { font-family: 'Inter', sans-serif; }
  </style>
</head>
<body class="min-h-screen bg-gray-50">

<!-- Header / Navbar -->
<header class="px-8 py-6 bg-white border-b">
  @include('admin.partials.navbar-tailwind')
</header>

<main class="max-w-7xl mx-auto px-6 py-10">

  <!-- Titre -->
  <div class="mb-10">
    <h1 class="text-3xl font-bold text-purple-700">Tableau de bord</h1>
    <p class="mt-2 text-gray-600">Vue d’ensemble de votre plateforme Event Planner</p>
  </div>

  <!-- Stats Cards -->
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
    <!-- Total Events -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition">
      <div class="flex items-center justify-between">
        <div>
          <p class="text-sm font-medium text-gray-600">Événements totaux</p>
          <h3 class="text-3xl font-bold text-gray-900 mt-1">{{ $totalEvents }}</h3>
          <p class="text-xs text-green-600 mt-2">
            <i class="fas fa-check-circle mr-1"></i>{{ $activeEvents }} actifs
          </p>
        </div>
        <div class="bg-purple-50 p-4 rounded-lg">
          <i class="fas fa-calendar-days text-purple-600 text-3xl"></i>
        </div>
      </div>
    </div>

    <!-- Total Users -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition">
      <div class="flex items-center justify-between">
        <div>
          <p class="text-sm font-medium text-gray-600">Utilisateurs</p>
          <h3 class="text-3xl font-bold text-gray-900 mt-1">{{ $totalUsers }}</h3>
          <p class="text-xs text-gray-600 mt-2">
            <i class="fas fa-users mr-1"></i>utilisateurs inscrits
          </p>
        </div>
        <div class="bg-green-50 p-4 rounded-lg">
          <i class="fas fa-user-group text-green-600 text-3xl"></i>
        </div>
      </div>
    </div>

    <!-- Total Registrations -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition">
      <div class="flex items-center justify-between">
        <div>
          <p class="text-sm font-medium text-gray-600">Inscriptions</p>
          <h3 class="text-3xl font-bold text-gray-900 mt-1">{{ $totalRegistrations }}</h3>
          <p class="text-xs text-blue-600 mt-2">
            <i class="fas fa-arrow-trend-up mr-1"></i>{{ $todayRegistrations }} aujourd’hui
          </p>
        </div>
        <div class="bg-blue-50 p-4 rounded-lg">
          <i class="fas fa-ticket-simple text-blue-600 text-3xl"></i>
        </div>
      </div>
    </div>

    <!-- Upcoming Events -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition">
      <div class="flex items-center justify-between">
        <div>
          <p class="text-sm font-medium text-gray-600">À venir</p>
          <h3 class="text-3xl font-bold text-gray-900 mt-1">{{ $upcomingEvents->count() }}</h3>
          <p class="text-xs text-orange-600 mt-2">
            <i class="fas fa-clock mr-1"></i>prochains événements
          </p>
        </div>
        <div class="bg-orange-50 p-4 rounded-lg">
          <i class="fas fa-calendar-week text-orange-600 text-3xl"></i>
        </div>
      </div>
    </div>
  </div>

  <!-- Graphs Section -->
  <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

    <!-- Graphique 1 : Inscriptions par mois -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
      <h3 class="text-lg font-semibold text-gray-800 mb-5 flex items-center gap-2">
        <i class="fas fa-chart-line text-purple-600"></i>
        Inscriptions par mois (12 derniers mois)
      </h3>
      <div class="h-72">
        <canvas id="registrationsChart"></canvas>
      </div>
    </div>

    <!-- Graphique 2 : Événements par catégorie -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
      <h3 class="text-lg font-semibold text-gray-800 mb-5 flex items-center gap-2">
        <i class="fas fa-chart-pie text-purple-600"></i>
        Événements par catégorie
      </h3>
      <div class="h-72">
        <canvas id="categoriesChart"></canvas>
      </div>
    </div>

    <!-- Graphique 3 : Évolution des utilisateurs -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
      <h3 class="text-lg font-semibold text-gray-800 mb-5 flex items-center gap-2">
        <i class="fas fa-user-plus text-purple-600"></i>
        Nouveaux utilisateurs par mois
      </h3>
      <div class="h-72">
        <canvas id="usersChart"></canvas>
      </div>
    </div>

    <!-- Graphique 4 : Taux de remplissage moyen -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
      <h3 class="text-lg font-semibold text-gray-800 mb-5 flex items-center gap-2">
        <i class="fas fa-percentage text-purple-600"></i>
        Taux de remplissage moyen par événement
      </h3>
      <div class="h-72">
        <canvas id="fillRateChart"></canvas>
      </div>
    </div>

  </div>

  <!-- Recent Activity (optionnel - tu peux garder ou supprimer) -->
  <div class="mt-10 bg-white rounded-xl shadow-sm border border-gray-200 p-6">
    <h3 class="text-lg font-semibold text-gray-800 mb-5 flex items-center gap-2">
      <i class="fas fa-history text-purple-600"></i>
      Activité récente
    </h3>

    @if($recentRegistrations->count() > 0)
      <div class="space-y-4 divide-y divide-gray-100">
        @foreach($recentRegistrations as $registration)
          <div class="pt-4 first:pt-0 flex items-start gap-4">
            <div class="flex-shrink-0">
              <img src="https://i.pravatar.cc/48?u={{ $registration->user->email }}" class="w-10 h-10 rounded-full">
            </div>
            <div class="flex-1 min-w-0">
              <p class="text-sm font-medium text-gray-900">
                {{ $registration->user->name }}
                <span class="text-gray-500">s'est inscrit à</span>
                <strong>{{ Str::limit($registration->event->title, 45) }}</strong>
              </p>
              <p class="text-xs text-gray-500 mt-1">
                {{ $registration->created_at->diffForHumans() }}
              </p>
            </div>
          </div>
        @endforeach
      </div>
    @else
      <p class="text-center text-gray-500 py-8">Aucune activité récente</p>
    @endif
  </div>

</main>

<!-- Scripts Chart.js -->
<script>
  // Données à remplacer par tes vraies données depuis le controller
  const months = ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Juin', 'Juil', 'Août', 'Sep', 'Oct', 'Nov', 'Déc'];

  // 1. Inscriptions par mois
  new Chart(document.getElementById('registrationsChart'), {
    type: 'line',
    data: {
      labels: months,
      datasets: [{
        label: 'Inscriptions',
        data: [12, 19, 25, 38, 55, 72, 68, 45, 32, 28, 41, 58], // ← à remplacer
        borderColor: '#7C3AED',
        backgroundColor: 'rgba(124, 58, 237, 0.15)',
        tension: 0.4,
        fill: true
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: { legend: { display: false } },
      scales: {
        y: { beginAtZero: true, grid: { color: '#f3f4f6' } },
        x: { grid: { display: false } }
      }
    }
  });

  // 2. Événements par catégorie (doughnut)
  new Chart(document.getElementById('categoriesChart'), {
    type: 'doughnut',
    data: {
      labels: ['Musique', 'Sport', 'Conférence', 'Atelier', 'Autre'], // ← à remplacer
      datasets: [{
        data: [42, 28, 19, 15, 6], // ← à remplacer
        backgroundColor: ['#7C3AED', '#10B981', '#F59E0B', '#EF4444', '#6B7280'],
        borderWidth: 1
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      cutout: '65%',
      plugins: { legend: { position: 'bottom' } }
    }
  });

  // 3. Nouveaux utilisateurs
  new Chart(document.getElementById('usersChart'), {
    type: 'bar',
    data: {
      labels: months,
      datasets: [{
        label: 'Nouveaux utilisateurs',
        data: [8, 15, 22, 35, 48, 62, 55, 40, 28, 22, 30, 45], // ← à remplacer
        backgroundColor: '#7C3AED',
        borderRadius: 6
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: { legend: { display: false } },
      scales: {
        y: { beginAtZero: true, grid: { color: '#f3f4f6' } },
        x: { grid: { display: false } }
      }
    }
  });

  // 4. Taux de remplissage moyen
  new Chart(document.getElementById('fillRateChart'), {
    type: 'bar',
    data: {
      labels: ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Juin'],
      datasets: [{
        label: 'Taux moyen (%)',
        data: [42, 58, 73, 89, 65, 78], // ← à remplacer
        backgroundColor: '#10B981',
        borderRadius: 6
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: { legend: { display: false } },
      scales: {
        y: {
          beginAtZero: true,
          max: 100,
          ticks: { callback: value => value + '%' }
        }
      }
    }
  });
</script>

</body>
</html>