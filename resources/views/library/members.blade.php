<x-app-layout>
    <x-slot name="title">Library Members</x-slot>

    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-2xl font-bold text-gray-900">Library Members</h1>
        <div class="flex items-center gap-3">
            @access('library.index')
                <a href="{{ route('library.index') }}" class="text-sm text-gray-500 hover:text-gray-700">← Books</a>
            @endaccess
            @access('library.members.store')
                <button type="button" aria-haspopup="dialog" x-on:click="$dispatch('open-modal', 'add-library-member')"
                        class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
                    Add Member
                </button>
            @endaccess
        </div>
    </div>

    <div class="mb-4 rounded-xl border border-gray-200 bg-white p-3">
        <form method="GET" action="{{ route('library.members') }}" class="flex gap-3">
            <input type="search" name="search" value="{{ $search }}" placeholder="Search by member number..." aria-label="Search by member number"
                   class="min-w-40 flex-1 rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500">
            <select name="type" aria-label="Member type" class="rounded-lg border border-gray-300 px-3 py-2 text-sm">
                <option value="">All Types</option>
                @foreach (['student', 'staff', 'outsider'] as $memberType)
                    <option value="{{ $memberType }}" @selected($type === $memberType)>{{ ucfirst($memberType) }}</option>
                @endforeach
            </select>
            <x-search-button />
            @if ($search !== '' || $type !== '')
                <a href="{{ route('library.members') }}" class="rounded-lg border border-gray-300 px-4 py-2 text-sm">Clear</a>
            @endif
        </form>
    </div>

    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white">
        <div class="overflow-x-auto">
            <table class="w-full text-[15px]">
                <thead class="border-b border-blue-100 bg-blue-50 dark:border-slate-700 dark:bg-slate-800">
                    <tr>
                        @foreach (['Member No', 'Type', 'Valid Until', 'Max Books', 'Status'] as $heading)
                            <th scope="col" class="px-5 py-3 text-left text-base font-bold text-blue-900 dark:text-blue-200">{{ $heading }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($members as $member)
                        <tr>
                            <td class="px-5 py-3 font-mono font-medium text-blue-600">{{ $member->member_no }}</td>
                            <td class="px-5 py-3">
                                <span @class(['rounded-full px-2 py-0.5 text-xs', 'bg-purple-100 text-purple-700' => $member->person_type === 'student', 'bg-blue-100 text-blue-700' => $member->person_type !== 'student'])>
                                    {{ ucfirst($member->person_type) }}
                                </span>
                            </td>
                            <td class="px-5 py-3 text-gray-500">{{ $member->valid_until?->format('d M Y') ?? 'No expiry' }}</td>
                            <td class="px-5 py-3 text-gray-700">{{ $member->max_books }}</td>
                            <td class="px-5 py-3"><x-record-status-switch :record="$member" /></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center text-gray-400">
                                {{ $search !== '' || $type !== '' ? 'No members match your search.' : 'No members yet.' }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($members->hasPages())
            <div class="border-t border-blue-100 bg-blue-50 px-5 py-4 text-base font-semibold dark:border-slate-700 dark:bg-slate-800">
                {{ $members->links() }}
            </div>
        @endif
    </div>

    @access('library.members.store')
        @php($memberErrors = $errors->getBag('libraryMember'))

        <x-modal name="add-library-member" :show="$memberErrors->any()" max-width="md" centered focusable>
            <section role="dialog" aria-modal="true" aria-labelledby="add-library-member-title">
                <header class="border-b border-gray-200 px-6 py-4">
                    <h2 id="add-library-member-title" class="text-lg font-semibold text-gray-900">Add Member</h2>
                </header>

                <form method="POST" action="{{ route('library.members.store') }}" x-modal-form="show" data-modal-reset
                      x-data="{ personType: @js($formType) }" x-init="$watch('show', visible => { if (!visible) $dispatch('reset-library-person') })">
                    @csrf
                    <div class="space-y-4 px-6 py-4">
                        <div>
                            <label for="library-person-type" class="mb-1 block text-sm font-medium text-gray-700">Type <span class="text-red-500">*</span></label>
                            <select id="library-person-type" name="person_type" x-model="personType" required data-modal-default="student"
                                    x-on:change="$dispatch('reset-library-person')"
                                    class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:ring-blue-500">
                                <option value="student" @selected($formType === 'student')>Student</option>
                                <option value="staff" @selected($formType === 'staff')>Staff</option>
                            </select>
                            <x-input-error :messages="$memberErrors->get('person_type')" data-modal-server-error="person_type" />
                        </div>

                        @foreach (['student' => 'Student', 'staff' => 'Staff member'] as $optionType => $label)
                            <div x-show="personType === @js($optionType)">
                                <x-searchable-select :id="'library-person-'.$optionType" name="person_id" :label="$label" required
                                    :search-url="route('library.members', ['person_options' => $optionType])"
                                    :options="$formType === $optionType ? $options : []"
                                    :selected="$formType === $optionType ? $selectedPerson : null"
                                    ::disabled="personType !== '{{ $optionType }}'"
                                    x-on:reset-library-person.window="selectedId = null; query = ''; open = false" />
                            </div>
                        @endforeach
                        <x-input-error :messages="$memberErrors->get('person_id')" data-modal-server-error="person_id" />

                        <div>
                            <label for="library-valid-until" class="mb-1 block text-sm font-medium text-gray-700">Valid Until</label>
                            <input id="library-valid-until" type="date" name="valid_until" value="{{ old('valid_until') }}" data-modal-default=""
                                   min="{{ today()->addDay()->toDateString() }}" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:ring-blue-500">
                            <x-input-error :messages="$memberErrors->get('valid_until')" data-modal-server-error="valid_until" />
                        </div>
                        <div>
                            <label for="library-max-books" class="mb-1 block text-sm font-medium text-gray-700">Max Books</label>
                            <input id="library-max-books" type="number" name="max_books" value="{{ old('max_books', 3) }}" data-modal-default="3"
                                   min="1" max="10" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:ring-blue-500">
                            <x-input-error :messages="$memberErrors->get('max_books')" data-modal-server-error="max_books" />
                        </div>
                    </div>

                    <footer data-modal-actions class="flex justify-between border-t border-gray-200 px-6 py-4">
                        <button type="button" x-on:click="$dispatch('close-modal', 'add-library-member')"
                                class="rounded-lg border border-gray-300 px-4 py-2 text-sm text-gray-600">Cancel</button>
                        <button type="submit" class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">Add Member</button>
                    </footer>
                </form>
            </section>
        </x-modal>
    @endaccess
</x-app-layout>
