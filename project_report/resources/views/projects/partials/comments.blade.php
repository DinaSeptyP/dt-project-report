<div id="comments-container"
  class="flex flex-col space-y-3 max-h-96 overflow-y-auto p-3 bg-gray-50 dark:bg-gray-800 rounded-lg shadow-inner">
  @forelse($comments as $comment)
    @php
      $isMe = $comment->user_id === auth()->id();
      $isUnread = !$comment->is_read && !$isMe;
    @endphp
    <div class="flex {{ $isMe ? 'justify-end' : 'justify-start' }}">
      <div class="flex items-start gap-3 max-w-xl">

        @if (!$isMe)
          <!-- Avatar -->
          <div
            class="flex-shrink-0 w-10 h-10 rounded-full bg-blue-500 text-white flex items-center justify-center font-semibold">
            {{ strtoupper(substr($comment->user->name, 0, 1)) }}
          </div>
        @endif

        <!-- Comment bubble -->
        <div
          class="px-4 py-2 rounded-2xl shadow-sm break-words
                 {{ $isMe
                     ? 'bg-green-500 text-white rounded-br-none dark:bg-green-600'
                     : 'bg-gray-100 dark:bg-gray-700 text-gray-900 dark:text-gray-100 rounded-bl-none' }}
                 {{ $isUnread ? 'border border-blue-400' : '' }}"
          data-unread="{{ $isUnread ? 1 : 0 }}"
          @if ($isUnread) style="animation: pulseUnread 1.5s infinite;" @endif>
          <div class="flex justify-between items-center mb-1 text-xs font-medium gap-2">
            <span class="font-semibold {{ $isMe ? 'text-gray-100' : 'text-gray-700 dark:text-gray-300' }}">
              {{ $comment->user->name }}
            </span>
            <span class="text-gray-500 dark:text-gray-400">{{ $comment->created_at->diffForHumans() }}</span>

          </div>
          <p class="text-sm leading-relaxed whitespace-pre-line">{{ $comment->comment }}</p>
        </div>

        @if ($isMe)
          <div
            class="flex-shrink-0 w-10 h-10 rounded-full bg-green-500 text-white flex items-center justify-center font-semibold dark:bg-green-600">
            {{ strtoupper(substr($comment->user->name, 0, 1)) }}
          </div>
        @endif

      </div>
    </div>
  @empty
    <div class="text-gray-500 dark:text-gray-400 text-center py-2">No comments yet.</div>
  @endforelse
</div>

<!-- Form input komentar -->
<form action="{{ route('comments.store', $project->id) }}" method="POST" class="mt-3 flex gap-2">
  @csrf
  <textarea name="comment" rows="2" placeholder="Type a comment..." autocomplete="off"
    class="flex-1 px-4 py-2 rounded-full shadow border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 focus:outline-none focus:ring focus:ring-blue-400 resize-none"
    onkeydown="if(event.key === 'Enter' && !event.shiftKey){event.preventDefault(); this.form.submit();}" required></textarea>
  <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-full hover:bg-blue-500 transition">
    Send
  </button>
</form>

<style>
  @keyframes pulseUnread {

    0%,
    100% {
      box-shadow: 0 0 0px rgba(59, 130, 246, 0.5);
    }

    50% {
      box-shadow: 0 0 10px rgba(59, 130, 246, 0.8);
    }
  }
</style>

<script>
  document.addEventListener('DOMContentLoaded', () => {
    const container = document.getElementById('comments-container');
    if (!container) return;

    const firstUnread = container.querySelector('div[data-unread="1"]');
    if (firstUnread) {
      firstUnread.scrollIntoView({
        behavior: 'smooth',
        block: 'start'
      });

      fetch('{{ route('comments.markAllRead', $project->id) }}', {
        method: 'POST',
        headers: {
          'X-CSRF-TOKEN': '{{ csrf_token() }}',
          'Accept': 'application/json'
        }
      }).then(() => {
        firstUnread.style.animation = '';
      });
    } else {
      container.scrollTop = container.scrollHeight;
    }
  });
</script>
