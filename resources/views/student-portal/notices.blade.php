<x-student-portal.layout title="Student notices">
    <div class="space-y-4">
        @forelse ($notices as $notice)
            <article class="rounded-xl border border-gray-200 bg-white px-5 py-4">
                <h2 class="text-lg font-semibold">{{ $notice->title }}</h2>
                <time class="text-sm text-gray-600" datetime="{{ $notice->published_at->toAtomString() }}">{{ $notice->published_at->format('d M Y') }}</time>
                <p class="mt-3 whitespace-pre-line text-sm leading-relaxed text-gray-700">{{ $notice->content }}</p>
            </article>
        @empty
            <p class="rounded-xl border border-gray-200 bg-white px-4 py-5 text-sm text-gray-600">There are no current notices for students.</p>
        @endforelse
    </div>
    {{ $notices->links() }}
</x-student-portal.layout>
