<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Admin - Inscriptions</title>

  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

  <style>
    body { font-family: 'Inter', sans-serif; }
    .event-thumb {
      width: 60px;
      height: 60px;
      object-fit: cover;
      border-radius: 8px;
      border: 1px solid #e5e7eb;
      background: #f3f4f6;
      flex-shrink: 0;
    }
    .badge-paid {
      @apply inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800;
    }
    .badge-pending {
      @apply inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800;
    }
  </style>
</head>
<body class="min-h-screen bg-gray-50">

<!-- Header -->
<header class="px-8 py-6 bg-white border-b">
  @include('admin.partials.navbar-tailwind')
</header>

<!-- Page content -->
<main class="max-w-6xl mx-auto p-8">

  <!-- Title + action -->
  <div class="flex items-center justify-between mb-8">
    <div>
      <h1 class="text-2xl font-bold text-purple-700">Liste des inscriptions</h1>
    </div>
  </div>

  <!-- Success message -->
  @if(session('success'))
    <div class="mb-6 bg-green-50 border border-green-200 text-green-800 px-5 py-3.5 rounded-lg text-sm flex items-center gap-3">
      <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
      </svg>
      {{ session('success') }}
    </div>
  @endif

  <!-- Table -->
  <div class="bg-white rounded-lg shadow-sm overflow-hidden">

    <table class="w-full text-left border-collapse">
      <thead class="bg-gray-50">
        <tr class="border-b">
          <th class="px-6 py-4 text-sm font-semibold text-gray-600">Utilisateur</th>
          <th class="px-6 py-4 text-sm font-semibold text-gray-600">Événement</th>
          <th class="px-6 py-4 text-sm font-semibold text-gray-600">Date d'inscription</th>
          <th class="px-6 py-4 text-sm font-semibold text-gray-600">Date de l'événement</th>
          <th class="px-6 py-4 text-sm font-semibold text-gray-600">Paiement</th>
          <th class="px-6 py-4 text-sm font-semibold text-gray-600 text-right pr-8">Actions</th>
        </tr>
      </thead>

      <tbody>
        @forelse($registrations as $registration)
          <tr class="hover:bg-gray-50 transition-colors">

            <!-- Utilisateur -->
            <td class="px-6 py-4">
              <div class="font-medium text-gray-900">{{ $registration->user->name }}</div>
              <div class="text-sm text-gray-500">{{ $registration->user->email }}</div>
            </td>

            <!-- Événement avec image -->
            <td class="px-6 py-4">
              <div class="flex items-center gap-3">
                @if($registration->event?->image)
                  <img 
                    src="{{ asset('storage/' . $registration->event->image) }}" 
                    alt="{{ $registration->event->title }}" 
                    class="event-thumb"
                  >
                @else
                  <div class="event-thumb flex items-center justify-center text-gray-400">
                    <i class="fas fa-image text-xl"></i>
                  </div>
                @endif

                <div>
                  <div class="font-medium text-gray-900">
                    {{ Str::limit($registration->event?->title ?? 'Événement supprimé', 45) }}
                  </div>
                  <div class="text-sm text-gray-500">
                    {{ $registration->event?->place ?: 'Lieu non précisé' }}
                  </div>
                </div>
              </div>
            </td>

            <!-- Date d'inscription -->
            <td class="px-6 py-4 text-sm text-gray-600">
              {{ $registration->created_at->format('d M Y') }}<br>
              <span class="text-xs text-gray-500">{{ $registration->created_at->format('H:i') }}</span>
            </td>

            <!-- Date de l'événement -->
            <td class="px-6 py-4 text-sm text-gray-600">
              {{ $registration->event?->start_date?->format('d M Y') ?? '—' }}
            </td>

            <!-- Statut paiement -->
            <td class="px-6 py-4">
              @if($registration->is_paid)
                <span class="badge-paid">
                  <svg class="w-3.5 h-3.5 mr-1" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                  </svg>
                  Payé
                </span>
              @else
                <span class="badge-pending">
                  <svg class="w-3.5 h-3.5 mr-1" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                  </svg>
                  En attente
                </span>
              @endif
            </td>

            <!-- Actions -->
            <td class="px-6 py-4 text-right pr-8">
              <div class="inline-flex items-center gap-2">
                <form action="{{ route('admin.registrations.destroy', $registration->id) }}"
                      method="POST"
                      class="inline"
                      onsubmit="return confirm('Voulez-vous vraiment supprimer cette inscription ?');">
                  @csrf
                  @method('DELETE')
                  <button type="submit"
                          class="px-3 py-1.5 text-sm border border-red-200 text-red-600 rounded-md hover:bg-red-50 transition">
                    Supprimer
                  </button>
                </form>
              </div>
            </td>

          </tr>
        @empty
          <tr>
            <td colspan="6" class="px-6 py-12 text-center text-gray-500">
              <div class="flex flex-col items-center gap-3">
                <svg class="w-12 h-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                </svg>
                <p>Aucune inscription pour le moment</p>
              </div>
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>

    <!-- Pagination -->
    <div class="px-6 py-5 border-t bg-gray-50">
      {{ $registrations->links('pagination::tailwind') }}
    </div>

  </div>

</main>

</body>
</html>