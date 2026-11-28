<x-app-layout><x-slot name="title">Edit Campus</x-slot>
<div class="flex items-center gap-3 mb-6">@access('campuses.index')
<a href="{{ route('campuses.index') }}" class="text-gray-400 hover:text-gray-600"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg></a>
@endaccess<div><h1 class="text-2xl font-bold text-gray-900">Edit Campus</h1><p class="text-sm text-gray-500">{{ $campus->name }}</p></div></div>
<div class="max-w-2xl">@access('campuses.update')
<form method="POST" action="{{ route('campuses.update', $campus) }}" class="bg-white rounded-xl border border-gray-200 p-6 space-y-4">@csrf @method('PUT')
<div><label class="block text-sm font-medium text-gray-700 mb-1">Name <span class="text-red-500">*</span></label><input type="text" name="name" value="{{ old('name', $campus->name) }}" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">@error('name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror</div>
<div><label class="block text-sm font-medium text-gray-700 mb-1">Address</label><textarea name="address" rows="2" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('address', $campus->address) }}</textarea></div>
<div><label class="block text-sm font-medium text-gray-700 mb-1">Phone</label><input type="text" name="phone" value="{{ old('phone', $campus->phone) }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"></div>
<div class="flex gap-3 pt-2 border-t border-gray-100">
                @access('campuses.index')
                <a href="{{ route('campuses.index') }}" class="px-5 py-2 border border-gray-300 rounded-lg text-sm text-gray-600 hover:bg-gray-50">Cancel</a>
                @endaccess
                <button type="submit" class="ml-auto px-5 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700"><svg class="w-4 h-4 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Update Campus</button>
            </div>
</form>
@endaccess</div></x-app-layout>
