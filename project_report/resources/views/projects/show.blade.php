<x-app-layout>
  <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
      {{ $project->name }}
    </h2>
  </x-slot>

  <!-- Back Button -->
  <div class="py-6 max-w-7xl mx-auto sm:px-6 lg:px-8">
    <div class="py-2 max-w-7xl mx-auto sm:px-6 lg:px-8">
      <a href="{{ route('projects.index') }}"
        class="inline-flex items-center px-4 py-2 bg-gray-200 dark:bg-gray-700 text-gray-800 dark:text-gray-200 rounded hover:bg-gray-300 dark:hover:bg-gray-600 transition">
        ← Back to Projects
      </a>
    </div>

    <div class="py-6 max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
      <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6">

        <!-- Project Info Cards -->
        <div class="mb-6 grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div class="p-4 bg-gray-100 dark:bg-gray-700 rounded-lg shadow-sm">
            <span class="font-semibold text-gray-700 dark:text-gray-200">Department:</span>
            <span class="text-gray-800 dark:text-gray-100">{{ $project->department }}</span>
          </div>
          <div class="p-4 bg-gray-100 dark:bg-gray-700 rounded-lg shadow-sm">
            <span class="font-semibold text-gray-700 dark:text-gray-200">Status:</span>
            <span class="text-gray-800 dark:text-gray-100">{{ str_replace('_', ' ', $project->status) }}</span>
          </div>
        </div>

        <!-- Comments Section -->
        <h3 class="text-lg font-semibold mb-2 text-gray-800 dark:text-gray-100">Comments</h3>

        @include('projects.partials.comments', ['comments' => $project->comments])

      </div>
    </div>
</x-app-layout>

<script>
  document.addEventListener('DOMContentLoaded', () => {
    const container = document.getElementById('comments-container');
    const projectId = {{ $project->id }};
    const form = document.getElementById('comment-form');

    async function fetchComments() {
      try {
        const res = await fetch(`/projects/${projectId}/comments/fetch`);
        const data = await res.json();

        container.innerHTML = '';
        data.comments.forEach(comment => {
          const isMe = comment.user_id === {{ auth()->id() }};
          const isUnread = !comment.is_read && !isMe;

          const bubble = document.createElement('div');
          bubble.className =
            `px-4 py-2 rounded-2xl shadow-sm break-words ${isMe ? 'bg-green-500 text-white rounded-br-none dark:bg-green-600' : 'bg-gray-100 dark:bg-gray-700 text-gray-900 dark:text-gray-100 rounded-bl-none'}`;
          if (isUnread) bubble.style.animation = 'pulseUnread 1.5s infinite';
          bubble.dataset.unread = isUnread ? 1 : 0;

          bubble.innerHTML = `
                    <div class="flex justify-between items-center mb-1 text-xs font-medium gap-2">
                        <span class="font-semibold ${isMe ? 'text-gray-100' : 'text-gray-700 dark:text-gray-300'}">${comment.user_name}</span>
                        <span class="text-gray-500 dark:text-gray-400">${comment.created_at}</span>
                    </div>
                    <p class="text-sm leading-relaxed whitespace-pre-line">${comment.comment}</p>
                `;

          const wrapper = document.createElement('div');
          wrapper.className = `flex ${isMe ? 'justify-end' : 'justify-start'} items-start gap-3 max-w-xl`;
          if (!isMe) {
            const avatar = document.createElement('div');
            avatar.className =
              'flex-shrink-0 w-10 h-10 rounded-full bg-blue-500 text-white flex items-center justify-center font-semibold';
            avatar.textContent = comment.user_name[0].toUpperCase();
            wrapper.appendChild(avatar);
          }

          wrapper.appendChild(bubble);

          if (isMe) {
            const avatar = document.createElement('div');
            avatar.className =
              'flex-shrink-0 w-10 h-10 rounded-full bg-green-500 text-white flex items-center justify-center font-semibold dark:bg-green-600';
            avatar.textContent = comment.user_name[0].toUpperCase();
            wrapper.appendChild(avatar);
          }

          const outer = document.createElement('div');
          outer.className = `flex ${isMe ? 'justify-end' : 'justify-start'}`;
          outer.appendChild(wrapper);

          container.appendChild(outer);
        });

        // Scroll ke unread pertama
        const firstUnread = container.querySelector('[data-unread="1"]');
        if (firstUnread) firstUnread.scrollIntoView({
          behavior: 'smooth',
          block: 'start'
        });
        else container.scrollTop = container.scrollHeight;

      } catch (err) {
        console.error('Failed to fetch comments', err);
      }
    }

    // Initial fetch
    fetchComments();

    // Polling every 3 seconds
    setInterval(fetchComments, 3000);

    // Submit form via AJAX
    document.addEventListener('DOMContentLoaded', () => {
      const form = document.getElementById('comment-form');
      if (!form) return;

      form.addEventListener('submit', async e => {
        e.preventDefault();
        const formData = new FormData(form);
        await fetch(form.action, {
          method: 'POST',
          body: formData
        });
        form.reset();
        fetchComments();
      });
    });
  });
</script>
