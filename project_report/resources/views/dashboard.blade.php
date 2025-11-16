<x-app-layout>
  <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
      {{ __('Dashboard') }}
    </h2>
  </x-slot>

  <div class="py-12">
    <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">

      <!-- Greeting -->
      <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
        <h1 class="text-2xl font-semibold text-gray-800 dark:text-gray-200">Halo, {{ auth()->user()->name }}</h1>
        <p class="mt-2 text-gray-600 dark:text-gray-400">
          Total Project: <span class="font-bold">{{ $totalProjects }}</span>
        </p>
      </div>

      <!-- Action Buttons -->
      <div class="flex flex-col sm:flex-row gap-4">
        <a href="{{ route('projects.index') }}"
          class="flex-1 text-center px-4 py-3 bg-blue-600 text-white rounded-lg shadow hover:bg-blue-500 transition">
          Lihat Project
        </a>

        @if (auth()->user()->role === 'admin')
          <a href="{{ route('projects.create') }}"
            class="flex-1 text-center px-4 py-3 bg-green-600 text-white rounded-lg shadow hover:bg-green-500 transition">
            Tambah Project
          </a>
        @endif
      </div>

    </div>
  </div>
</x-app-layout>
