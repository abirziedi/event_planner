<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Admin - Catégories</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
  <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="min-h-screen bg-gray-50">

  <!-- Header -->
  <header class="px-8 py-6 bg-white border-b">
    @include('admin.partials.navbar-tailwind')
  </header>

  <!-- Page content -->
  <main class="max-w-6xl mx-auto p-8">
    <div class="flex items-center justify-between mb-6">
      <h1 class="text-2xl font-bold text-purple-700">List of categories</h1>
      <!-- Open create modal button -->
      <button id="openCreateBtn" class="bg-purple-600 text-white px-4 py-2 rounded-md hover:bg-purple-700 transition">
        Create category
      </button>
    </div>

    <!-- Table / List -->
    <div class="bg-white rounded-lg shadow-sm overflow-hidden">
      <table class="w-full text-left">
        <thead class="bg-gray-50">
          <tr>
            <th class="px-6 py-3 text-sm text-gray-500">Category</th>
            <th class="px-6 py-3 text-sm text-gray-500 w-44 text-right">Actions</th>
          </tr>
        </thead>
        <tbody>
          @foreach($categories ?? [] as $cat)
            @php
              $catId = is_object($cat) ? ($cat->id ?? '') : ($cat['id'] ?? '');
              $catLabel = is_object($cat) ? ($cat->name ?? $cat->title ?? '') : ($cat['name'] ?? $cat['title'] ?? '');
            @endphp
            <tr class="border-t">
              <td class="px-6 py-4 text-sm text-gray-700">{{ $catLabel }}</td>
              <td class="px-6 py-3 text-sm text-right text-gray-600">
                <div class="inline-flex items-center space-x-2 justify-end">
                  <!-- Edit: open edit modal -->
                  <button
                    class="editBtn px-3 py-1 rounded-md border border-purple-600 text-purple-600 hover:bg-purple-50 text-sm"
                    data-id="{{ $catId }}"
                    data-name="{{ $catLabel }}"
                    type="button"
                    aria-label="Edit {{ $catLabel }}"
                  >
                    Edit
                  </button>

                  <!-- Delete: open delete confirmation modal -->
                  <button
                    class="deleteBtn px-3 py-1 rounded-md border border-red-300 text-red-600 hover:bg-red-50 text-sm"
                    data-id="{{ $catId }}"
                    data-name="{{ $catLabel }}"
                    type="button"
                    aria-label="Delete {{ $catLabel }}"
                  >
                    Delete
                  </button>
                </div>
              </td>
            </tr>
          @endforeach

          @if(empty($categories) || count($categories) === 0)
            <tr><td class="px-6 py-6 text-sm text-gray-500" colspan="2">Aucune catégorie</td></tr>
          @endif
        </tbody>
      </table>
    </div>
  </main>

  <!-- Overlay -->
  <div id="overlay" class="fixed inset-0 bg-black bg-opacity-50 hidden z-40"></div>

  <!-- Modal: Create Category -->
  <div id="modalCreate" class="fixed inset-0 flex items-center justify-center hidden z-50 px-4">
    <div class="bg-white w-full max-w-md rounded-2xl shadow-2xl overflow-hidden">
      <div class="p-6">
        <h2 class="text-xl md:text-2xl font-bold text-center">Create category</h2>

        <form id="createForm" action="{{ route('admin.categories.store') }}" method="POST" class="mt-6" novalidate>
          @csrf

          <div class="mb-4">
            <label for="create-name" class="block text-xs font-medium text-gray-600 mb-2">Category name</label>
            <input
              id="create-name"
              name="name"
              type="text"
              value="{{ old('name') }}"
              placeholder="Enter category name"
              class="w-full px-3 py-2 rounded-md border border-gray-200 bg-gray-50 focus:bg-white focus:ring-2 focus:ring-purple-500 focus:border-transparent text-sm @error('name') border-red-500 @enderror"
              required
            >
            @error('name')
              <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
            @enderror
          </div>

          <div class="flex items-center justify-between gap-4 mt-6">
            <button type="button" id="cancelCreateBtn" class="flex-1 py-2 rounded-md border border-purple-600 text-purple-600 hover:bg-purple-50 transition text-sm">
              Cancel
            </button>

            <button type="submit" class="flex-1 py-2 rounded-md bg-gradient-to-r from-purple-600 to-purple-500 text-white hover:from-purple-700 hover:to-purple-600 transition text-sm">
              Create
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Modal: Edit Category (uses PUT now to match routes) -->
  <div id="modalEdit" class="fixed inset-0 flex items-center justify-center hidden z-50 px-4">
    <div class="bg-white w-full max-w-md rounded-2xl shadow-2xl overflow-hidden">
      <div class="p-6">
        <h2 class="text-xl md:text-2xl font-bold text-center">Edit category</h2>

        <form id="editForm" action="#" method="POST" class="mt-6" novalidate>
          @csrf
          @method('PUT')

          <input type="hidden" id="edit-id" name="edit_id" value="{{ old('edit_id') ?? '' }}">

          <div class="mb-4">
            <label for="edit-name" class="block text-xs font-medium text-gray-600 mb-2">Category name</label>
            <input
              id="edit-name"
              name="name"
              type="text"
              value="{{ old('name', '') }}"
              placeholder="Enter category name"
              class="w-full px-3 py-2 rounded-md border border-gray-200 bg-gray-50 focus:bg-white focus:ring-2 focus:ring-purple-500 focus:border-transparent text-sm @if($errors->any() && old('edit_id')) border-red-500 @endif"
              required
            >
            @if($errors->any() && old('edit_id'))
              @error('name')
                <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
              @enderror
            @endif
          </div>

          <div class="flex items-center justify-between gap-4 mt-6">
            <button type="button" id="cancelEditBtn" class="flex-1 py-2 rounded-md border border-purple-600 text-purple-600 hover:bg-purple-50 transition text-sm">
              Cancel
            </button>

            <button type="submit" class="flex-1 py-2 rounded-md bg-gradient-to-r from-purple-600 to-purple-500 text-white hover:from-purple-700 hover:to-purple-600 transition text-sm">
              Save
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Modal: Delete Confirmation -->
  <div id="modalDelete" class="fixed inset-0 flex items-center justify-center hidden z-50 px-4">
    <div class="bg-white w-full max-w-md rounded-2xl shadow-2xl overflow-hidden">
      <div class="p-6">
        <h3 class="text-lg font-semibold text-center">Confirm deletion</h3>
        <p id="delete-text" class="text-sm text-center text-gray-600 mt-3">Are you sure you want to delete this category?</p>

        <form id="deleteForm" action="#" method="POST" class="mt-6">
          @csrf
          @method('DELETE')

          <div class="flex items-center justify-between gap-4">
            <button type="button" id="cancelDeleteBtn" class="flex-1 py-2 rounded-md border border-gray-300 text-gray-700 hover:bg-gray-50 transition text-sm">
              Cancel
            </button>

            <button type="submit" class="flex-1 py-2 rounded-md bg-red-600 text-white hover:bg-red-700 transition text-sm">
              Delete
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <script>
    (function () {
      const openCreateBtn = document.getElementById('openCreateBtn');
      const overlay = document.getElementById('overlay');

      const modalCreate = document.getElementById('modalCreate');
      const cancelCreateBtn = document.getElementById('cancelCreateBtn');
      const createForm = document.getElementById('createForm');

      const modalEdit = document.getElementById('modalEdit');
      const cancelEditBtn = document.getElementById('cancelEditBtn');
      const editForm = document.getElementById('editForm');
      const editNameInput = document.getElementById('edit-name');
      const editIdInput = document.getElementById('edit-id');

      const modalDelete = document.getElementById('modalDelete');
      const cancelDeleteBtn = document.getElementById('cancelDeleteBtn');
      const deleteForm = document.getElementById('deleteForm');
      const deleteText = document.getElementById('delete-text');

      // base URL for categories (rendered by Blade)
      const baseUrl = "{{ url('admin/categories') }}";

      // Utility open/close
      function open(modal) {
        overlay.classList.remove('hidden');
        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
        const input = modal.querySelector('input[type="text"], input[type="search"], textarea');
        if (input) input.focus();
      }
      function close(modal) {
        overlay.classList.add('hidden');
        modal.classList.add('hidden');
        document.body.style.overflow = '';
      }

      // Create modal
      if (openCreateBtn) {
        openCreateBtn.addEventListener('click', function () {
          if (createForm) createForm.reset();
          open(modalCreate);
        });
      } else console.warn('openCreateBtn not found');

      if (cancelCreateBtn) cancelCreateBtn.addEventListener('click', function () { close(modalCreate); });

      // Edit buttons: set action to PUT /admin/categories/{id}
      const editButtons = document.querySelectorAll('.editBtn');
      if (editButtons.length === 0) console.warn('No .editBtn found on page');
      editButtons.forEach(btn => {
        btn.addEventListener('click', function () {
          const id = this.getAttribute('data-id');
          const name = this.getAttribute('data-name') || '';

          if (!id) {
            console.error('Edit button missing data-id');
            return;
          }

          // set action to update route (PUT)
          editForm.action = baseUrl + '/' + id;
          editNameInput.value = name;
          editIdInput.value = id;
          open(modalEdit);
        });
      });

      if (cancelEditBtn) cancelEditBtn.addEventListener('click', function () { close(modalEdit); });

      // Delete buttons: set action to DELETE /admin/categories/{id}
      const deleteButtons = document.querySelectorAll('.deleteBtn');
      if (deleteButtons.length === 0) console.warn('No .deleteBtn found on page');
      deleteButtons.forEach(btn => {
        btn.addEventListener('click', function () {
          const id = this.getAttribute('data-id');
          const name = this.getAttribute('data-name') || '';
          if (!id) {
            console.error('Delete button missing data-id');
            return;
          }
          deleteForm.action = baseUrl + '/' + id;
          deleteText.textContent = `Are you sure you want to delete "${name}"? This action cannot be undone.`;
          open(modalDelete);
        });
      });

      if (cancelDeleteBtn) cancelDeleteBtn.addEventListener('click', function () { close(modalDelete); });

      // close on overlay click
      if (overlay) {
        overlay.addEventListener('click', function () {
          [modalCreate, modalEdit, modalDelete].forEach(m => m && close(m));
        });
      }

      // close on ESC
      document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
          [modalCreate, modalEdit, modalDelete].forEach(m => m && close(m));
        }
      });

      // If server-side validation produced errors:
      // - for edit: old('edit_id') present -> open edit modal and fill with old values
      // - for create: no edit_id -> open create modal
      @if(old('edit_id'))
        (function() {
          const id = "{{ old('edit_id') }}";
          editForm.action = baseUrl + '/' + id;
          editNameInput.value = {!! json_encode(old('name')) !!} || '';
          editIdInput.value = id;
          open(modalEdit);
        })();
      @elseif ($errors->any() && old('name') && !old('edit_id'))
        (function() { open(modalCreate); })();
      @endif

    })();
  </script>
</body>
</html>