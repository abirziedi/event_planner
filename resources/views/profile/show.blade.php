<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Mon profil — Event Planner</title>

  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
  <style>
    body { font-family: 'Inter', sans-serif; }
    .profile-avatar{
      width:128px;
      height:128px;
      border-radius:50%;
      object-fit:cover;
      border:4px solid #fff;
      box-shadow:0 8px 24px rgba(2,6,23,0.08);
    }
    @media(min-width:768px){
      .profile-avatar{ width:160px; height:160px; }
    }
  </style>
</head>
<body class="min-h-screen bg-gray-50">

  <!-- Header -->
  <header class="px-8 py-6 bg-white border-b">
    @if(View::exists('admin.partials.navbar-tailwind'))
      @include('admin.partials.navbar-tailwind')
    @else
      <div class="max-w-6xl mx-auto flex items-center justify-between">
        <a href="{{ route('home') }}" class="text-xl font-bold text-gray-800">Event <span class="text-purple-600">Planner</span></a>
        <div class="flex items-center gap-3">
          @auth
            <div class="text-sm text-gray-700">{{ Auth::user()->name }}</div>
          @endauth
        </div>
      </div>
    @endif
  </header>

  <main class="max-w-6xl mx-auto p-8">

    <div class="flex items-center justify-between mb-6">
      <h1 class="text-2xl font-bold text-purple-700">Mon profil</h1>

      <div class="flex items-center gap-3">
        <button id="openEditBtn" type="button" class="inline-flex items-center gap-2 bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-md transition">
          Editer
        </button>
      </div>
    </div>

    @php
      $user = $user ?? Auth::user();
      $isAdmin = $user->role === 'admin';

      // Resolve profile image
      $profileImage = null;
      if (!empty($user->profile_image) && \Illuminate\Support\Str::startsWith($user->profile_image, ['http://','https://'])) {
          $profileImage = $user->profile_image;
      } elseif (!empty($user->profile_image)) {
          $profileImage = asset('storage/' . $user->profile_image);
      } elseif (!empty($user->avatar_url)) {
          $profileImage = $user->avatar_url;
      } else {
          $profileImage = 'https://ui-avatars.com/api/?name=' . urlencode($user->name) . '&background=efefef&color=5b21b6&size=256';
      }
    @endphp

    <!-- Profile card -->
    <div class="bg-white rounded-lg shadow-sm overflow-hidden">
      <div class="p-6 md:p-8 grid grid-cols-1 md:grid-cols-3 gap-6 items-start">

        <!-- Avatar & basic -->
        <div class="col-span-1 flex flex-col items-center md:items-start">
          <img id="profileImageDisplay" src="{{ $profileImage }}" alt="Avatar" class="profile-avatar">
          <div class="mt-4 text-center md:text-left">
            <div class="text-lg font-bold text-gray-800">{{ $user->name }}</div>
            <div class="text-sm text-gray-500 mt-1">{{ $user->email }}</div>
            <div class="mt-3 inline-flex items-center gap-2 text-xs text-gray-600">
              <span class="px-2 py-1 bg-gray-100 rounded-full border text-gray-700">{{ strtoupper($user->role ?? 'user') }}</span>
            </div>
          </div>
        </div>

        <!-- Main details -->
        <div class="col-span-2">
          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="p-4 bg-gray-50 rounded-lg border">
              <div class="text-xs text-gray-500">ID</div>
              <div class="text-base font-semibold text-gray-800 mt-1">{{ $user->id }}</div>
            </div>

            <div class="p-4 bg-gray-50 rounded-lg border">
              <div class="text-xs text-gray-500">Téléphone</div>
              <div class="text-base font-semibold text-gray-800 mt-1">{{ $user->phone ?? '—' }}</div>
            </div>

            <div class="p-4 bg-gray-50 rounded-lg border md:col-span-2">
              <div class="text-xs text-gray-500">Email</div>
              <div class="text-base font-semibold text-gray-800 mt-1">{{ $user->email }}</div>
            </div>

            @unless($isAdmin)
              <div class="p-4 bg-gray-50 rounded-lg border md:col-span-2">
                <div class="text-xs text-gray-500">Informations complémentaires</div>
                <div class="text-sm text-gray-700 mt-1">
                  @if(method_exists($user, 'registrations'))
                    @php $regs = $user->registrations()->with('event')->latest()->limit(5)->get(); @endphp
                    <div class="mt-2">
                      <div class="text-xs text-gray-500">Dernières inscriptions</div>
                      @if($regs->count())
                        <ul class="mt-2 list-disc list-inside text-sm text-gray-700">
                          @foreach($regs as $reg)
                            <li>{{ $reg->event->title ?? 'Event #' . $reg->event_id }} <span class="text-gray-400">— {{ $reg->created_at->format('d M Y') }}</span></li>
                          @endforeach
                        </ul>
                      @else
                        <div class="text-gray-500 mt-1">Aucune inscription récente.</div>
                      @endif
                    </div>
                  @else
                    <div class="text-gray-500">Aucune information supplémentaire disponible.</div>
                  @endif
                </div>
              </div>
            @endunless
          </div>
        </div>

      </div>
    </div>

  </main>

  <!-- Overlay + Modal Edit -->
  <div id="overlay" class="fixed inset-0 bg-black bg-opacity-50 hidden z-40"></div>

  <div id="modalEdit" class="fixed inset-0 flex items-center justify-center hidden z-50 px-4">
    <div class="bg-white w-full max-w-2xl rounded-2xl shadow-2xl overflow-hidden">
      <div class="p-6">
        <h2 class="text-xl md:text-2xl font-bold text-center">Editer mon profil</h2>

        <form id="editForm" action="{{ route('profile.update') }}" method="POST" class="mt-6" enctype="multipart/form-data" novalidate>
          @csrf
          @method('PUT')

          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <!-- Name -->
            <div class="mb-4 md:col-span-2">
              <label for="name" class="block text-xs font-medium text-gray-600 mb-2">Nom</label>
              <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required
                     class="w-full px-3 py-2 rounded-md border border-gray-200 bg-gray-50 focus:bg-white focus:ring-2 focus:ring-purple-500 focus:border-transparent text-sm @error('name') border-red-500 @enderror">
              @error('name') <p class="text-red-500 text-xs mt-2">{{ $message }}</p> @enderror
            </div>

            <!-- Phone -->
            <div class="mb-4">
              <label for="phone" class="block text-xs font-medium text-gray-600 mb-2">Téléphone</label>
              <input id="phone" name="phone" type="text" value="{{ old('phone', $user->phone) }}"
                     class="w-full px-3 py-2 rounded-md border border-gray-200 bg-gray-50 focus:bg-white focus:ring-2 focus:ring-purple-500 focus:border-transparent text-sm @error('phone') border-red-500 @enderror">
              @error('phone') <p class="text-red-500 text-xs mt-2">{{ $message }}</p> @enderror
            </div>

            <!-- Profile image -->
            <div class="mb-4">
              <label for="profile_image" class="block text-xs font-medium text-gray-600 mb-2">Photo de profil</label>
              <div class="flex items-center gap-4">
                <img id="preview" src="{{ $profileImage }}" alt="preview" class="w-20 h-20 rounded-full object-cover border">
                <div class="flex-1">
                  <input id="profile_image" name="profile_image" type="file" accept="image/*"
                         class="w-full text-sm text-gray-700 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:bg-purple-600 file:text-white @error('profile_image') border-red-500 @enderror">
                  @error('profile_image') <p class="text-red-500 text-xs mt-2">{{ $message }}</p> @enderror
                  <p class="text-xs text-gray-500 mt-2">Formats acceptés: jpg, png, webp. Max 2MB.</p>
                </div>
              </div>
            </div>
          </div>

          <div class="flex items-center justify-between gap-4 mt-6">
            <button type="button" id="cancelEditBtn" class="flex-1 py-2 rounded-md border border-gray-300 text-gray-700 hover:bg-gray-50 transition text-sm">
              Annuler
            </button>

            <button type="submit" class="flex-1 py-2 rounded-md bg-gradient-to-r from-purple-600 to-purple-500 text-white hover:from-purple-700 hover:to-purple-600 transition text-sm">
              Enregistrer
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <script>
    (function () {
      const openEditBtn = document.getElementById('openEditBtn');
      const overlay = document.getElementById('overlay');
      const modalEdit = document.getElementById('modalEdit');
      const cancelEditBtn = document.getElementById('cancelEditBtn');
      const editForm = document.getElementById('editForm');
      const profileInput = document.getElementById('profile_image');
      const preview = document.getElementById('preview');
      const profileImageDisplay = document.getElementById('profileImageDisplay');

      function open(modal) {
        overlay.classList.remove('hidden');
        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
        const input = modal.querySelector('input[type="text"], input[type="file"]');
        if (input) input.focus();
      }
      function close(modal) {
        overlay.classList.add('hidden');
        modal.classList.add('hidden');
        document.body.style.overflow = '';
      }

      if (openEditBtn) {
        openEditBtn.addEventListener('click', function () {
          open(modalEdit);
        });
      }

      if (cancelEditBtn) {
        cancelEditBtn.addEventListener('click', function () {
          close(modalEdit);
        });
      }

      if (overlay) {
        overlay.addEventListener('click', function () {
          close(modalEdit);
        });
      }

      document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
          close(modalEdit);
        }
      });

      if (profileInput) {
        profileInput.addEventListener('change', function (e) {
          const file = e.target.files && e.target.files[0];
          if (!file) {
            preview.src = "{{ $profileImage }}";
            return;
          }
          const reader = new FileReader();
          reader.onload = function (ev) {
            preview.src = ev.target.result;
          };
          reader.readAsDataURL(file);
        });
      }

      @if($errors->any())
        (function() {
          open(modalEdit);
        })();
      @endif
    })();
  </script>

</body>
</html>