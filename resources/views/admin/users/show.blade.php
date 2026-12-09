<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Admin - User profile</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
  <div class="container py-6">
    <a href="{{ route('admin.users.index') }}" class="btn btn-link mb-4">&larr; Back to users</a>

    <div class="card mb-4">
      <div class="card-body d-flex gap-4">
        <img src="{{ $user->profile_image ?? $user->avatar_url ?? (isset($user->avatar) ? asset('storage/'.$user->avatar) : 'https://ui-avatars.com/api/?name=' . urlencode($user->name)) }}" alt="avatar" style="width:96px;height:96px;object-fit:cover;border-radius:12px;">
        <div>
          <h4 class="mb-1">{{ $user->name }}</h4>
          <p class="mb-1 text-muted">{{ $user->email }}</p>
          <p class="mb-1"><strong>Phone:</strong> {{ $user->phone ?? '—' }}</p>
          <p class="mb-1"><strong>Role:</strong> {{ strtoupper($user->role) }}</p>
        </div>
      </div>
    </div>

    <h5>Registrations</h5>
    @if($user->registrations && $user->registrations->count())
      <ul class="list-group">
        @foreach($user->registrations as $reg)
          <li class="list-group-item">
            {{ $reg->event->title ?? 'Event #' . $reg->event_id }} — {{ $reg->created_at->format('d M Y') }}
          </li>
        @endforeach
      </ul>
    @else
      <div class="text-muted">No registrations.</div>
    @endif

  </div>
</body>
</html>