<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Admin - Events</title>

<script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

  <style>
    body { font-family: 'Inter', sans-serif; }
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
  <div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold text-purple-700">List of events</h1>

    <a href="{{ route('admin.events.create') }}"
       class="bg-purple-600 text-white px-4 py-2 rounded-md hover:bg-purple-700 transition">
      Create event
    </a>
  </div>

  <!-- Alerts -->
  @if(session('success'))
    <div class="mb-6 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-md text-sm">
      {{ session('success') }}
    </div>
  @endif

  <!-- Table -->
  <div class="bg-white rounded-lg shadow-sm overflow-hidden">
    <table class="w-full text-left">
      <thead class="bg-gray-50">
        <tr>
          <th class="px-6 py-3 text-sm text-gray-500">Image</th>
          <th class="px-6 py-3 text-sm text-gray-500">Title</th>
          <th class="px-6 py-3 text-sm text-gray-500">Dates</th>
          <th class="px-6 py-3 text-sm text-gray-500">Location</th>
          <th class="px-6 py-3 text-sm text-gray-500">Places dispo</th>
          <th class="px-6 py-3 text-sm text-gray-500">Prix</th>
          <th class="px-6 py-3 text-sm text-gray-500">Status</th>
          <th class="px-6 py-3 text-sm text-gray-500 w-44 text-right">Actions</th>
        </tr>
      </thead>

      <tbody>
        @forelse($events as $event)
          <tr class="border-t">

            <!-- IMAGE -->
            <td class="px-6 py-4">
              @if(!empty($event->image))
                <img
                  src="{{ asset('storage/' . $event->image) }}"
                  alt="Event image"
                  class="w-16 h-16 rounded-md object-cover border"
                >
              @else
                <div class="w-16 h-16 flex items-center justify-center bg-gray-100 rounded-md text-gray-400 text-xs">
                  No image
                </div>
              @endif
            </td>

            <!-- TITLE -->
            <td class="px-6 py-4 text-sm font-medium text-gray-800">
              {{ $event->title }}
            </td>

            <!-- DATES -->
            <td class="px-6 py-4 text-sm text-gray-600">
              @if($event->start_date)
                {{ \Carbon\Carbon::parse($event->start_date)->format('d M Y') }}
              @else
                —
              @endif

              @if($event->end_date)
                <br>
                <span class="text-xs text-gray-400">
                  → {{ \Carbon\Carbon::parse($event->end_date)->format('d M Y') }}
                </span>
              @endif
            </td>

            <!-- LOCATION -->
            <td class="px-6 py-4 text-sm text-gray-600">
              {{ $event->place ?: '—' }}
            </td>
            <!-- Places disponibles -->
            <td class="px-6 py-4 text-center text-sm">
              @php
                $registered = $event->registrations()->count();
                $capacity   = $event->capacity ?? 0;
                $available  = $capacity > 0 ? max(0, $capacity - $registered) : 'Illimité';
              @endphp

              @if($capacity > 0)
                <span class="{{ $available > 0 ? 'text-green-600 font-medium' : 'text-red-600 font-bold' }}">
                  {{ $available }}
                </span>
                <span class="text-xs text-gray-500 block">({{ $registered }} / {{ $capacity }})</span>
              @else
                <span class="text-gray-600">Illimité</span>
              @endif
            </td>

            <!-- Prix -->
            <td class="px-6 py-4 text-sm">
              @if($event->is_free)
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                  Gratuit
                </span>
              @elseif($event->price && $event->price > 0)
                <span class="font-medium text-gray-900">
                  {{ number_format($event->price, 2, ',', ' ') }} TND
                </span>
              @else
                <span class="text-gray-400">—</span>
              @endif
            </td>

            <!-- STATUS -->
            <td class="px-6 py-4">
              @if($event->is_active)
                <span class="inline-flex px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">
                  Active
                </span>
              @else
                <span class="inline-flex px-3 py-1 rounded-full text-xs font-semibold bg-gray-200 text-gray-600">
                  Inactive
                </span>
              @endif
            </td>

            <!-- ACTIONS -->
            <td class="px-6 py-3 text-sm text-right">
              <div class="inline-flex items-center space-x-2 justify-end">

                <a href="{{ route('admin.events.edit', $event->id) }}"
                   class="px-3 py-1 rounded-md border border-purple-600 text-purple-600 hover:bg-purple-50 text-sm">
                  Edit
                </a>

                <form action="{{ route('admin.events.destroy', $event->id) }}"
                      method="POST"
                      onsubmit="return confirm('Delete this event?')">
                  @csrf
                  @method('DELETE')
                  <button
                    class="px-3 py-1 rounded-md border border-red-300 text-red-600 hover:bg-red-50 text-sm">
                    Delete
                  </button>
                </form>

              </div>
            </td>

          </tr>
        @empty
          <tr>
            <td colspan="6" class="px-6 py-6 text-sm text-gray-500 text-center">
              No events found
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>

    <!-- Pagination -->
    @if($events->hasPages())
      <div class="px-6 py-4 border-t bg-gray-50">
        {{ $events->links() }}
      </div>
    @endif

  </div>
</main>

</body>
</html>
