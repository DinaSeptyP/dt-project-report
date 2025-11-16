<x-app-layout>
  <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
      Project List
    </h2>
  </x-slot>

  <div class="py-6 max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
    <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6">

      <!-- Top Bar -->
      <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-4 gap-4">
        @if (auth()->user()->isAdmin())
          <a href="{{ route('projects.create') }}"
            class="px-4 py-2 bg-blue-600 text-white rounded-lg shadow hover:bg-blue-500 transition">
            + Add Project
          </a>
        @endif

        <form method="GET" class="w-full sm:w-auto">
          <select name="department"
            class="form-select dark:bg-gray-700 dark:text-gray-100 rounded border-gray-300 dark:border-gray-600 p-2 w-full sm:w-auto min-w-[180px]"
            onchange="this.form.submit()">
            <option value="">All Departments</option>
            @foreach ($departments as $dept)
              <option value="{{ $dept }}" {{ $department == $dept ? 'selected' : '' }}>
                {{ $dept }}
              </option>
            @endforeach
          </select>
        </form>
      </div>

      <!-- Table -->
      <div class="overflow-x-auto">
        <table class="min-w-full table-auto border-collapse">
          <thead>
            <tr class="text-gray-700 dark:text-gray-200 bg-gray-100 dark:bg-gray-700">
              <th class="border-b p-3 text-left">Name</th>
              <th class="border-b p-3 text-left">Department</th>
              <th class="border-b p-3 text-left">Status</th>
              <th class="border-b p-3 text-left">Last Update</th>
              @if (auth()->user()->isAdmin())
                <th class="border-b p-3 text-left">Action</th>
              @endif
            </tr>
          </thead>
          <tbody class="text-gray-800 dark:text-gray-100">
            @foreach ($projects as $p)
              <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition cursor-pointer"
                onclick="window.location='{{ route('projects.show', $p->id) }}'">
                <!-- Name -->
                <td class="border-b p-3 whitespace-nowrap">
                  {{ $p->name }}
                </td>

                <td class="border-b p-3 whitespace-nowrap">{{ $p->department }}</td>

                <!-- Status + Inline Edit + Notif -->
                <td class="border-b p-3 whitespace-nowrap">
                  <div class="inline-flex items-center gap-2">

                    <!-- Status dot -->
                    <span
                      class="w-4 h-4 rounded-full {{ $p->status == 'in_progress' ? 'bg-yellow-400' : 'bg-green-500' }}"></span>

                    <!-- Inline select -->
                    <form action="{{ route('projects.update', $p->id) }}" method="POST" class="m-0">
                      @csrf
                      @method('PUT')
                      <select name="status" onchange="@if (auth()->user()->role == 'admin') this.form.submit() @endif"
                        onclick="event.stopPropagation()" @if (auth()->user()->role != 'admin') disabled @endif
                        class="rounded border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 px-2 py-1 text-sm min-w-[120px]">
                        <option value="in_progress" {{ $p->status == 'in_progress' ? 'selected' : '' }}>
                          In Progress
                        </option>
                        <option value="released" {{ $p->status == 'released' ? 'selected' : '' }}>
                          Released
                        </option>
                      </select>
                    </form>

                    <!-- Notif dot clickable -->
                    @php
                      $userNotif = $p
                          ->notifications()
                          ->where('user_id', auth()->id())
                          ->where('is_read', false)
                          ->first();
                    @endphp
                    @if ($userNotif)
                      <button class="w-3 h-3 rounded-full bg-red-500 animate-pulse"
                        onclick="markNotifAsRead(event, {{ $userNotif->id }})"></button>
                    @endif
                  </div>
                </td>

                <td class="border-b p-3 whitespace-nowrap">
                  {{ $p->last_update->format('Y-m-d H:i') }}
                </td>

                <!-- Actions -->
                @if (auth()->user()->isAdmin())
                  <td class="border-b p-3 flex gap-2 whitespace-nowrap">
                    <a href="{{ route('projects.edit', $p->id) }}"
                      class="px-3 py-1 bg-yellow-400 text-white rounded hover:bg-yellow-300 transition">
                      Edit
                    </a>
                    <form action="{{ route('projects.destroy', $p->id) }}" method="POST"
                      onclick="event.stopPropagation()">
                      @csrf @method('DELETE')
                      <button class="px-3 py-1 bg-red-600 text-white rounded hover:bg-red-500 transition"
                        onclick="return confirm('Delete?')">Delete</button>
                    </form>
                @endif
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>

    </div>
  </div>
</x-app-layout>

<script>
  function markNotifAsRead(e, notifId) {
    e.stopPropagation();
    fetch(`/notifications/${notifId}/read`, {
        method: 'POST',
        headers: {
          'X-CSRF-TOKEN': '{{ csrf_token() }}',
          'Accept': 'application/json'
        }
      })
      .then(res => res.json())
      .then(() => {
        e.target.classList.remove('animate-pulse');
        e.target.classList.remove('bg-red-500');
        e.target.style.backgroundColor = 'transparent';
      })
      .catch(err => console.error('Mark as read failed', err));
  }
</script>
