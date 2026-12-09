<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Admin - Users Management</title>

  <script src="https://cdn.tailwindcss.com"></script>
  <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

  <style>
    body { font-family: 'Inter', sans-serif; }
    @media (max-width: 640px) {
      main { padding: 1rem !important; }
      .users-filter { flex-wrap: wrap; }
      .users-filter input, .users-filter select { min-width: 0; width: 100%; }
      .users-filter button { min-height: 42px; }
    }
  </style>
</head>
<body class="min-h-screen bg-gray-50">

<!-- Header -->
<header class="px-8 py-6 bg-white border-b">
  @include('admin.partials.navbar-tailwind')
</header>

<main class="max-w-6xl mx-auto p-8">

  <!-- Title + action -->
  <div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold text-purple-700">Users management</h1>

    @if(Route::has('admin.users.create'))
      <a href="{{ route('admin.users.create') }}"
         class="bg-purple-600 text-white px-4 py-2 rounded-md hover:bg-purple-700 transition">
        Create user
      </a>
   
    @endif
  </div>

  <!-- Filters -->
  <div class="mb-6 grid grid-cols-1 md:grid-cols-3 gap-4">
    <form method="GET" action="{{ route('admin.users.index') }}" class="users-filter col-span-1 md:col-span-2 flex gap-3">
      <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by name, email or phone..."
             class="flex-1 px-4 py-2 rounded-lg border border-gray-200 bg-white focus:ring-2 focus:ring-purple-500 outline-none">
      <select name="role" class="w-48 px-3 py-2 rounded-lg border border-gray-200 bg-white">
        <option value="">All roles</option>
        <option value="user" {{ request('role') == 'user' ? 'selected' : '' }}>User</option>
        <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Admin</option>
      </select>
      <button type="submit" class="bg-purple-600 text-white px-4 rounded-md">Filter</button>
    </form>

    <div class="flex items-center justify-end gap-3">
      <div class="text-sm text-gray-600">Total users: <span class="font-semibold">{{ $users->total() }}</span></div>
    </div>
  </div>

  <!-- Alerts -->
  @if(session('success'))
    <div class="mb-6 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-md text-sm">
      {{ session('success') }}
    </div>
  @endif
  @if(session('error'))
    <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-md text-sm">
      {{ session('error') }}
    </div>
  @endif

  <!-- Table -->
  <div class="bg-white rounded-lg shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
      <table class="min-w-full divide-y">
        <thead class="bg-gray-50">
          <tr>
            <th class="px-6 py-3 text-xs text-gray-500 text-left">ID</th>
            <th class="px-6 py-3 text-xs text-gray-500 text-left">User</th>
            <th class="px-6 py-3 text-xs text-gray-500 text-left">Email</th>
            <th class="px-6 py-3 text-xs text-gray-500 text-left">Phone</th>
            <th class="px-6 py-3 text-xs text-gray-500 text-left">Role</th>
            <th class="px-6 py-3 text-xs text-gray-500 text-left">Account status</th>
            <th class="px-6 py-3 text-xs text-gray-500 text-left">Joined</th>
            <th class="px-6 py-3 text-xs text-gray-500 text-right w-48">Actions</th>
          </tr>
        </thead>

        <tbody class="bg-white divide-y">
          @php $adminCount = \App\Models\User::where('role','admin')->count(); @endphp

          @forelse($users as $user)
            @php
              // Resolve profile image robustly (handles external URLs, stored paths, avatar_url or avatar fields)
              if (!empty($user->profile_image) && \Illuminate\Support\Str::startsWith($user->profile_image, ['http://','https://'])) {
                  $profileImage = $user->profile_image;
              } elseif (!empty($user->profile_image)) {
                  $profileImage = asset('storage/' . ltrim($user->profile_image, '/'));
              } elseif (!empty($user->avatar_url) && \Illuminate\Support\Str::startsWith($user->avatar_url, ['http://','https://'])) {
                  $profileImage = $user->avatar_url;
              } elseif (!empty($user->avatar)) {
                  $profileImage = \Illuminate\Support\Str::startsWith($user->avatar, ['http://','https://']) ? $user->avatar : asset('storage/' . ltrim($user->avatar, '/'));
              } else {
                  $profileImage = 'https://ui-avatars.com/api/?name=' . urlencode($user->name) . '&background=efefef&color=5b21b6&size=256';
              }

              $phone = $user->phone ?? '-';
              // prefer a preloaded count (registrations_count) if available, otherwise count relationship
              $userRegs = $user->registrations_count ?? (method_exists($user, 'registrations') ? $user->registrations()->count() : 0);
            @endphp

            <tr class="hover:bg-gray-50">
              <td class="px-6 py-4 text-sm text-gray-700">{{ $user->id }}</td>

              <td class="px-6 py-4 flex items-center gap-3">
                <img src="{{ $profileImage }}" alt="avatar" class="w-10 h-10 rounded-md object-cover border">
                <div>
                  <div class="font-semibold text-gray-800">{{ $user->name }}</div>

                  {{-- Registrations line:
                       - If user has >0 registrations -> always show count
                       - If user has 0 registrations:
                           • show "Registrations: 0" for non-admin viewers
                           • hide it for admin viewers (requested behavior)
                  --}}
                  @if($userRegs > 0)
                    <div class="text-xs text-gray-500">Registrations: <span class="font-medium text-gray-700">{{ $userRegs }}</span></div>
                  @else
                    @unless(auth()->user()->role === 'admin')
                      <div class="text-xs text-gray-500">Registrations: <span class="font-medium text-gray-700">0</span></div>
                    @endunless
                  @endif

                </div>
              </td>

              <td class="px-6 py-4 text-sm text-gray-600">{{ $user->email }}</td>

              <td class="px-6 py-4 text-sm text-gray-600">{{ $phone }}</td>

              <td class="px-6 py-4 text-sm">
                @if($user->role === 'admin')
                  <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-semibold bg-purple-100 text-purple-700">ADMIN</span>
                @else
                  <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-700">USER</span>
                @endif
              </td>

              <td class="px-6 py-4 text-sm">
                @if($user->blocked_at)
                  <span class="inline-flex rounded-full bg-red-100 px-2 py-1 text-xs font-semibold text-red-700">BLOCKED</span>
                @else
                  <span class="inline-flex rounded-full bg-green-100 px-2 py-1 text-xs font-semibold text-green-700">ACTIVE</span>
                @endif
              </td>

              <td class="px-6 py-4 text-sm text-gray-500">{{ optional($user->created_at)->format('d M Y') }}</td>

              <td class="px-6 py-4 text-sm text-right">
                <div class="flex items-center justify-end gap-2" x-data>
                  <!-- View profile: open Alpine modal
                       Use JSON encoding for strings to avoid JS injection / quoting issues -->
                  <button
                    @click="$dispatch('open-user-modal', {
                      id: {{ (int) $user->id }},
                      name: {!! json_encode($user->name) !!},
                      email: {!! json_encode($user->email) !!},
                      role: {!! json_encode($user->role) !!},
                      profile_image: {!! json_encode($profileImage) !!},
                      phone: {!! json_encode($phone) !!},
                      joined: {!! json_encode(optional($user->created_at)->format('d M Y H:i')) !!},
                      registrations: {{ (int) $userRegs }}
                    })"
                    class="px-3 py-1 rounded-md border text-sm text-gray-700 hover:bg-gray-50">
                    View
                  </button>

                  @if($user->role === 'user' && !$user->blocked_at)
                    <form action="{{ route('admin.users.block', $user) }}" method="POST" onsubmit="return confirm('Block this user?');">
                      @csrf
                      <button type="submit" class="px-3 py-1 rounded-md border border-amber-200 text-sm text-amber-700 hover:bg-amber-50">Block</button>
                    </form>
                  @endif

                  <!-- Delete (disallow deleting self or last admin) -->
                  @if(auth()->user()->id !== $user->id && !($user->role === 'admin' && $adminCount <= 1))
                    <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Delete this user?');">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="px-3 py-1 rounded-md border border-red-200 text-sm text-red-600 hover:bg-red-50">Delete</button>
                    </form>
                  @else
                    <button disabled class="px-3 py-1 rounded-md border text-sm text-gray-400 bg-gray-50 cursor-not-allowed" title="{{ auth()->user()->id === $user->id ? 'Cannot delete yourself' : 'Cannot delete the last admin' }}">
                      Delete
                    </button>
                  @endif
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="8" class="px-6 py-8 text-center text-gray-500">No users found.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <!-- Pagination -->
    @if($users->hasPages())
      <div class="px-6 py-4 border-t bg-gray-50">
        <div class="flex items-center justify-between">
          <div class="text-sm text-gray-600">Showing {{ $users->firstItem() ?? 0 }} - {{ $users->lastItem() ?? 0 }} of {{ $users->total() }}</div>
          <div>
            {{ $users->withQueryString()->links() }}
          </div>
        </div>
      </div>
    @endif
  </div>
</main>

<!-- Alpine modal for viewing user -->
<div
  x-data="{ open: false, user: {} }"
  x-on:open-user-modal.window="user = $event.detail; open = true"
  x-show="open"
  x-cloak
  class="fixed inset-0 z-50 flex items-center justify-center px-4 py-6"
  style="background: rgba(2,6,23,0.5);"
>
  <div @click.outside="open = false" class="max-w-2xl w-full bg-white rounded-2xl shadow-xl overflow-hidden">
    <div class="p-6">
      <div class="flex items-start gap-4">
        <img :src="user.profile_image" alt="profile" class="w-20 h-20 rounded-lg object-cover border">
        <div class="flex-1">
          <div class="flex items-center justify-between gap-4">
            <h3 class="text-xl font-bold text-gray-800" x-text="user.name">Name</h3>
            <div>
              <span class="text-sm text-gray-500" x-text="user.role && user.role.toUpperCase()"></span>
            </div>
          </div>
          <div class="text-sm text-gray-600 mt-2">
            <div><strong>Email:</strong> <span x-text="user.email"></span></div>
            <div class="mt-1"><strong>Phone:</strong> <span x-text="user.phone"></span></div>
            <div class="mt-1"><strong>Joined:</strong> <span x-text="user.joined"></span></div>
            <div class="mt-1"><strong>Registrations:</strong> <span x-text="user.registrations"></span></div>
          </div>
        </div>
      </div>
    </div>

    <div class="px-6 py-4 bg-gray-50 flex items-center justify-end gap-3">
      @if(Route::has('admin.users.show'))
        <a :href="`{{ url('admin/users') }}/` + user.id" x-show="user.id" class="px-4 py-2 rounded-md border text-sm text-purple-700 hover:bg-purple-50">Open profile</a>
      @endif
      <button @click="open = false" class="px-4 py-2 rounded-md border bg-white text-sm">Close</button>
    </div>
  </div>
</div>

</body>
</html>