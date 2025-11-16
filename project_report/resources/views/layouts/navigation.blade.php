<nav x-data="{ open: false }" class="bg-white dark:bg-gray-800 border-b border-gray-100 dark:border-gray-700">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex justify-between h-16">

      <!-- Logo + Nav -->
      <div class="flex items-center">
        <a href="{{ route('dashboard') }}">
          <x-application-logo class="block h-9 w-auto fill-current text-gray-800 dark:text-gray-200" />
        </a>

        <div class="hidden sm:flex sm:ms-10 space-x-8">
          <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">Dashboard</x-nav-link>
          <x-nav-link :href="route('projects.index')" :active="request()->routeIs('projects.index')">Projects</x-nav-link>
          <x-nav-link :href="route('projects.report')" :active="request()->routeIs('projects.report')">Project Report</x-nav-link>
        </div>
      </div>

      <!-- User Actions (Notif + Admin) -->
      <div class="flex items-center space-x-3">
        <!-- Notifications -->
        <div class="relative inline-block" x-data="notificationsDropdown()" x-init="init()">
          <button @click="toggle()" class="px-2 py-1 bg-gray-200 dark:bg-gray-700 rounded relative">
            🔔
            <template x-if="unread > 0">
              <span class="absolute top-0 right-0 w-3 h-3 bg-red-500 rounded-full animate-pulse"></span>
            </template>
          </button>

          <div x-show="open" @click.away="open = false"
            class="absolute right-0 mt-2 w-80 bg-white dark:bg-gray-800 border rounded shadow-lg z-50 transition origin-top-right"
            x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100" x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95">

            <template x-if="notifications.length === 0">
              <div class="px-3 py-2 text-gray-500 dark:text-gray-400">No new notifications</div>
            </template>

            <template x-for="notif in notifications" :key="notif.id">
              <div @click="openChat(notif)"
                class="px-3 py-2 flex justify-between items-center cursor-pointer hover:bg-gray-100 dark:hover:bg-gray-700"
                :class="{ 'bg-gray-100 dark:bg-gray-700': !notif.is_read }">
                <div class="flex flex-col">
                  <span class="font-semibold text-gray-800 dark:text-gray-200" x-text="notif.project_name"></span>
                  <span class="text-xs text-gray-500 dark:text-gray-400" x-text="notif.time"></span>
                </div>
                <span x-show="!notif.is_read" class="w-2 h-2 bg-blue-500 rounded-full animate-pulse"></span>
              </div>
            </template>
          </div>
        </div>

        <!-- Admin Dropdown -->
        <x-dropdown align="right" width="48">
          <x-slot name="trigger">
            <button
              class="inline-flex items-center px-3 py-2 border border-transparent text-sm font-medium rounded-md
                                   text-gray-500 dark:text-gray-400 bg-white dark:bg-gray-800 hover:text-gray-700 dark:hover:text-gray-300
                                   focus:outline-none transition ease-in-out duration-150">
              <div>{{ Auth::user()->name }}</div>
              <div class="ms-1">
                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                  <path fill-rule="evenodd"
                    d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                    clip-rule="evenodd" />
                </svg>
              </div>
            </button>
          </x-slot>
          <x-slot name="content">
            <x-dropdown-link :href="route('profile.edit')">Profile</x-dropdown-link>
            <form method="POST" action="{{ route('logout') }}">@csrf
              <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">Log
                Out</x-dropdown-link>
            </form>
          </x-slot>
        </x-dropdown>

        <!-- Hamburger (mobile) -->
        <div class="-me-2 flex sm:hidden">
          <button @click="open = !open"
            class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 dark:text-gray-500 hover:text-gray-500 dark:hover:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-900 focus:outline-none focus:bg-gray-100 dark:focus:bg-gray-900 focus:text-gray-500 dark:focus:text-gray-400 transition duration-150 ease-in-out">
            <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
              <path :class="{ 'hidden': open, 'inline-flex': !open }" class="inline-flex" stroke-linecap="round"
                stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
              <path :class="{ 'hidden': !open, 'inline-flex': open }" class="hidden" stroke-linecap="round"
                stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- Responsive Menu (mobile) -->
  <div :class="{ 'block': open, 'hidden': !open }" class="hidden sm:hidden">
    <div class="pt-2 pb-3 space-y-1">
      <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">Dashboard</x-responsive-nav-link>
      <x-responsive-nav-link :href="route('projects.index')" :active="request()->routeIs('projects.index')">Projects</x-responsive-nav-link>
      <x-responsive-nav-link :href="route('projects.report')" :active="request()->routeIs('projects.report')">Project Report</x-responsive-nav-link>
    </div>

    <div class="pt-4 pb-1 border-t border-gray-200 dark:border-gray-600">
      <div class="px-4">
        <div class="font-medium text-base text-gray-800 dark:text-gray-200">{{ Auth::user()->name }}</div>
        <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
      </div>

      <div class="mt-3 space-y-1">
        <x-responsive-nav-link :href="route('profile.edit')">Profile</x-responsive-nav-link>
        <form method="POST" action="{{ route('logout') }}">@csrf
          <x-responsive-nav-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">Log
            Out</x-responsive-nav-link>
        </form>
      </div>
    </div>
  </div>
</nav>

<script>
  function notificationsDropdown() {
    return {
      open: false,
      notifications: [],
      unread: 0,

      init() {
        this.fetchNotifications();
        setInterval(() => this.fetchNotifications(), 10000);
      },

      toggle() {
        this.open = !this.open;
      },

      fetchNotifications() {
        fetch('{{ route('notifications.fetch') }}')
          .then(res => res.json())
          .then(data => {
            this.notifications = data.notifications;
            this.unread = data.unread;
          })
          .catch(err => console.error('Failed to fetch notifications', err));
      },

      openChat(notif) {
        // mark as read
        fetch(`/notifications/${notif.id}/read`, {
          method: 'POST',
          headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
          }
        }).then(() => {
          notif.is_read = true;
          this.unread = this.notifications.filter(n => !n.is_read).length;
        });

        // scroll ke chat jika ada
        const chatEl = document.getElementById(`project-${notif.project_id}-chat`);
        if (chatEl) chatEl.scrollIntoView({
          behavior: 'smooth',
          block: 'start'
        });

        this.open = false;
      }
    }
  }
</script>
