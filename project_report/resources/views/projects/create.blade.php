<x-app-layout>
  <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
      Add New Project
    </h2>
  </x-slot>

  <div class="py-6 max-w-lg mx-auto sm:px-6 lg:px-8">
    <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6 space-y-4">

      <form action="{{ route('projects.store') }}" method="POST" class="space-y-4">
        @csrf

        <div>
          <label class="block text-gray-700 dark:text-gray-200">Name</label>
          <input type="text" name="name"
            class="w-full rounded border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 p-2">
        </div>

        <div>
          <label class="block text-gray-700 dark:text-gray-200">Department</label>
          <select name="department"
            class="w-full rounded border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 p-2">
            <option value="IT">IT</option>
            <option value="HR">HR</option>
            <option value="Finance">Finance</option>
          </select>
        </div>

        <div>
          <label class="block text-gray-700 dark:text-gray-200">Status</label>
          <select name="status"
            class="w-full rounded border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 p-2">
            <option value="in_progress">In Progress</option>
            <option value="released">Released</option>
          </select>
        </div>

        <button class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-500 transition">
          Save
        </button>
      </form>

    </div>
  </div>
</x-app-layout>
