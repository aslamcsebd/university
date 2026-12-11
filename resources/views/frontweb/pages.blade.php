<x-app-layout>
    <x-slot name="title">Front Website CMS</x-slot>

    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Front Website CMS</h1>
        <p class="text-sm text-gray-500 mt-1">Manage the public-facing website content</p>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <table class="w-full text-[15px]">
            <thead class="bg-blue-50 border-b border-blue-100">
                <tr>
                    <th class="text-left px-5 py-3 text-base font-bold text-blue-900">Section</th>
                    <th class="text-left px-5 py-3 text-base font-bold text-blue-900">Description</th>
                    <th class="row-action-heading text-right px-5 py-3 text-base font-bold text-blue-900">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @access('frontweb.sliders.index')
                <tr class="hover:bg-gray-50">
                    <td class="px-5 py-3 font-medium text-gray-900">Sliders</td>
                    <td class="px-5 py-3 text-gray-500">Homepage banner images and slides</td>
                    <td class="row-action-cell px-5 py-3 text-right">
                        <div class="row-actions flex justify-end">
                            <x-row-action icon="view" label="Manage Sliders" show-label href="{{ route('frontweb.sliders.index') }}" />
                        </div>
                    </td>
                </tr>
                @endaccess
                @access('frontweb.news.index')
                <tr class="hover:bg-gray-50">
                    <td class="px-5 py-3 font-medium text-gray-900">News</td>
                    <td class="px-5 py-3 text-gray-500">News articles and announcements</td>
                    <td class="row-action-cell px-5 py-3 text-right">
                        <div class="row-actions flex justify-end">
                            <x-row-action icon="view" label="Manage News" show-label href="{{ route('frontweb.news.index') }}" />
                        </div>
                    </td>
                </tr>
                @endaccess
                @access('events.index')
                <tr class="hover:bg-gray-50">
                    <td class="px-5 py-3 font-medium text-gray-900">Events</td>
                    <td class="px-5 py-3 text-gray-500">Public events calendar</td>
                    <td class="row-action-cell px-5 py-3 text-right">
                        <div class="row-actions flex justify-end">
                            <x-row-action icon="view" label="Manage Events" show-label href="{{ route('events.index') }}" />
                        </div>
                    </td>
                </tr>
                @endaccess
            </tbody>
        </table>
    </div>
</x-app-layout>
