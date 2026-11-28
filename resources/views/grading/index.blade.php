<x-app-layout>
    <x-slot name="title">Grading Systems</x-slot>
    <div class="flex items-center justify-between mb-6">
        <div><h1 class="text-2xl font-bold text-gray-900">Grading Systems</h1><p class="text-sm text-gray-500 mt-1">Configure grade scales and GPA rules</p></div>
        @access('grading.create')
        <button onclick="document.getElementById('createGradingModal').classList.remove('hidden')"
                class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg> Add Grading System
        </button>
        @endaccess
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
        @forelse($systems as $system)
        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <div class="flex items-start justify-between mb-3">
                <div>
                    <h3 class="font-semibold text-gray-900">{{ $system->name }}</h3>
                    <p class="text-xs text-gray-500 mt-0.5">Max GPA: {{ $system->max_gpa }} · {{ $system->grade_rules_count }} grades</p>
                </div>
                <div class="flex items-center gap-2">
                    <x-record-status-switch :record="$system" />
                    @if($system->is_default)<span class="px-2 py-0.5 bg-blue-100 text-blue-700 rounded-full text-xs">Default</span>@endif
                    @access('grading.edit')
                    <a href="{{ route('grading.edit', $system) }}" class="p-1.5 text-gray-400 hover:text-blue-600 hover:bg-blue-50 rounded"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg></a>
                    @endaccess
                    @access('grading.destroy')
                    <form method="POST" action="{{ route('grading.destroy', $system) }}" data-confirm="Delete?">@csrf @method('DELETE')
                        <button type="submit" class="p-1.5 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg></button>
                    </form>
                    @endaccess
                </div>
            </div>
            @if($system->description)<p class="text-xs text-gray-500 mb-3">{{ $system->description }}</p>@endif
            @access('grading.edit')
            <a href="{{ route('grading.edit', $system) }}" class="text-xs text-blue-600 hover:underline">Edit grade rules →</a>
            @endaccess
        </div>
        @empty
        <div class="col-span-3 bg-white rounded-xl border border-gray-200 p-12 text-center text-gray-400">
            No grading systems yet. @access('grading.create')
            <button onclick="document.getElementById('createGradingModal').classList.remove('hidden')" class="text-blue-600">Create one →</button>
            @endaccess
        </div>
        @endforelse
        @if($systems->hasPages())<div class="mt-5">{{ $systems->links() }}</div>@endif
    </div>

    {{-- Create Grading System Modal --}}
    @access('grading.create')
    <div id="createGradingModal" class="{{ $errors->any() ? '' : 'hidden' }} fixed inset-0 z-50 flex items-center justify-center p-4">
        <div class="absolute inset-0 bg-black/40" onclick="document.getElementById('createGradingModal').classList.add('hidden')"></div>
        <div class="relative bg-white rounded-xl shadow-xl w-full max-w-md">
            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200">
                <h2 class="text-base font-semibold text-gray-900">Add Grading System</h2>
                <button type="button" onclick="document.getElementById('createGradingModal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            @access('grading.store')
            <form method="POST" action="{{ route('grading.store') }}">
                @csrf
                <div class="px-6 py-4 space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Name <span class="text-red-500">*</span></label>
                        <input type="text" name="name" value="{{ old('name') }}" required placeholder="e.g. Standard 4.0 GPA"
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Max GPA <span class="text-red-500">*</span></label>
                        <input type="number" name="max_gpa" value="{{ old('max_gpa', 4.0) }}" required min="1" max="5" step="0.5"
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                        <textarea name="description" rows="2" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('description') }}</textarea>
                    </div>
                    <div class="flex items-center gap-2">
                        <input type="checkbox" name="is_default" value="1" {{ old('is_default') ? 'checked' : '' }} class="rounded border-gray-300 text-blue-600">
                        <label class="text-sm text-gray-700">Set as Default Grading System</label>
                    </div>
                </div>
                <div class="flex justify-end gap-3 px-6 py-4 border-t border-gray-100">
                    <button type="button" onclick="document.getElementById('createGradingModal').classList.add('hidden')"
                            class="px-4 py-2 border border-gray-300 rounded-lg text-sm text-gray-600 hover:bg-gray-50">Cancel</button>
                    <button type="submit" class="px-5 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">Create & Add Rules</button>
                </div>
            </form>
            @endaccess
        </div>
    </div>
    @endaccess

</x-app-layout>
