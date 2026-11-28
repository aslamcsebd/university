<x-app-layout>
    <x-slot name="title">Reports & Analytics</x-slot>
    <div class="mb-6"><h1 class="text-2xl font-bold text-gray-900">Reports & Analytics</h1><p class="text-sm text-gray-500 mt-1">System-wide reports and statistics</p></div>
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4 mb-6">
        <x-stat-card :value="$stats['total_students']" label="Active Students" accent="text-blue-600" />
        <x-stat-card :value="$stats['total_staff']" label="Active Staff" accent="text-green-600" />
        <x-stat-card :value="number_format($stats['fees_this_month'])" label="Fees This Month" accent="text-purple-600" />
        <x-stat-card :value="number_format($stats['expenses_month'])" label="Expenses This Month" accent="text-red-600" />
        <x-stat-card :value="$stats['overdue_books']" label="Overdue Books" accent="text-orange-600" />
        <x-stat-card :value="$stats['pending_leaves']" label="Pending Leaves" accent="text-yellow-600" />
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        @access('reports.students')
        <a href="{{ route('reports.students') }}" class="bg-white rounded-xl border border-gray-200 p-5 hover:shadow-sm transition-shadow flex items-center gap-4"><span class="px-3 py-1.5 rounded-lg text-sm font-medium bg-blue-100 text-blue-700">View →</span><span class="font-medium text-gray-900">Students Report</span></a>
        @endaccess
        @access('reports.fees')
        <a href="{{ route('reports.fees') }}" class="bg-white rounded-xl border border-gray-200 p-5 hover:shadow-sm transition-shadow flex items-center gap-4"><span class="px-3 py-1.5 rounded-lg text-sm font-medium bg-green-100 text-green-700">View →</span><span class="font-medium text-gray-900">Fees Collected</span></a>
        @endaccess
        @access('reports.salary')
        <a href="{{ route('reports.salary') }}" class="bg-white rounded-xl border border-gray-200 p-5 hover:shadow-sm transition-shadow flex items-center gap-4"><span class="px-3 py-1.5 rounded-lg text-sm font-medium bg-purple-100 text-purple-700">View →</span><span class="font-medium text-gray-900">Salary Report</span></a>
        @endaccess
        @access('reports.finance')
        <a href="{{ route('reports.finance') }}" class="bg-white rounded-xl border border-gray-200 p-5 hover:shadow-sm transition-shadow flex items-center gap-4"><span class="px-3 py-1.5 rounded-lg text-sm font-medium bg-yellow-100 text-yellow-700">View →</span><span class="font-medium text-gray-900">Finance Overview</span></a>
        @endaccess
        @access('reports.library')
        <a href="{{ route('reports.library') }}" class="bg-white rounded-xl border border-gray-200 p-5 hover:shadow-sm transition-shadow flex items-center gap-4"><span class="px-3 py-1.5 rounded-lg text-sm font-medium bg-indigo-100 text-indigo-700">View →</span><span class="font-medium text-gray-900">Library History</span></a>
        @endaccess
    </div>
</x-app-layout>
