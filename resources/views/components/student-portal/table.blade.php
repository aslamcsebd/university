@props(['title', 'headers', 'records', 'empty'])

<section class="space-y-3">
    <h2 class="text-lg font-semibold">{{ $title }}</h2>
    @if ($records->isEmpty())
        <p class="rounded-xl border border-gray-200 bg-white px-4 py-5 text-sm text-gray-600">{{ $empty }}</p>
    @else
        <div class="overflow-x-auto rounded-xl border border-gray-200 bg-white">
            <table aria-label="{{ $title }}" class="w-full text-left text-sm">
                <thead class="bg-gray-100 text-gray-700">
                    <tr class="[&>th]:px-4 [&>th]:py-3 [&>th]:font-semibold">
                        @foreach ($headers as $header)
                            <th scope="col">{{ $header }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 [&>tr>td]:px-4 [&>tr>td]:py-3">
                    {{ $slot }}
                </tbody>
            </table>
        </div>
    @endif
    {{ $records->links() }}
</section>
