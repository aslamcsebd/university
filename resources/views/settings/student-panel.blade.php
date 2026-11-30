<x-app-layout>
    <x-slot name="title">Student Panel</x-slot>

    <div class="max-w-3xl space-y-5">
        <section class="rounded-xl border border-gray-200 bg-white p-5">
            <h2 class="text-base font-semibold text-gray-900">Student access</h2>
            <p class="mt-2 text-sm text-gray-600">Assign the Student role and link the login account to one active student record. In Roles &amp; Permissions, select the View permissions the Student role needs under Student Portal.</p>
            <ul class="mt-3 grid gap-2 text-sm text-gray-700 sm:grid-cols-2">
                @foreach (\App\Support\StudentPortalNavigation::PAGES as $page)
                    <li>{{ $page['label'] }}</li>
                @endforeach
            </ul>
            @access('roles.index')
                <a href="{{ route('roles.index') }}" class="mt-4 inline-block text-sm font-semibold text-indigo-700 hover:underline">Open Roles &amp; Permissions</a>
            @endaccess
        </section>
        <section class="rounded-xl border border-gray-200 bg-white p-5">
            <h2 class="text-base font-semibold text-gray-900">Account recovery</h2>
            <p class="mt-2 text-sm text-gray-600">Students use the Forgot password link on the university sign-in page. The reset email goes to the login email address on their account.</p>
        </section>
    </div>
</x-app-layout>
