<x-app-layout>
  <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
      Edit Project
    </h2>
  </x-slot>

  <div class="py-6 max-w-3xl mx-auto sm:px-6 lg:px-8">
    <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6">
      <form action="{{ route('projects.update', $project->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label class="block mb-1">Name</label>
        <input type="text" name="name" value="{{ $project->name }}"
          class="form-input w-full mb-4 dark:bg-gray-700 dark:text-gray-100 rounded border-gray-300 dark:border-gray-600 p-2">

        <label class="block mb-1">Department</label>
        <select name="department"
          class="form-select w-full mb-4 dark:bg-gray-700 dark:text-gray-100 rounded border-gray-300 dark:border-gray-600 p-2">
          @foreach (['IT', 'HR', 'Finance'] as $dept)
            <option value="{{ $dept }}" {{ $project->department == $dept ? 'selected' : '' }}>{{ $dept }}
            </option>
          @endforeach
        </select>

        <label class="block mb-1">Status</label>
        <select name="status"
          class="form-select w-full mb-4 dark:bg-gray-700 dark:text-gray-100 rounded border-gray-300 dark:border-gray-600 p-2">
          <option value="in_progress" {{ $project->status == 'in_progress' ? 'selected' : '' }}>In Progress</option>
          <option value="released" {{ $project->status == 'released' ? 'selected' : '' }}>Released</option>
        </select>

        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-500 transition">
          Update Project
        </button>
      </form>
    </div>
  </div>
</x-app-layout>
