<x-guest-layout>
    <h1 class="text-xl font-semibold">{{ __('Reset your password') }}</h1>
    <p class="mb-4 mt-2 text-sm text-gray-600">
        {{ __('Enter the email address you use to sign in. We will email you a link to choose a new password.') }}
    </p>

    @if (session('status'))
        <p class="mb-4 text-sm font-medium text-green-700" role="status">{{ session('status') }}</p>
    @endif

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" autocomplete="username" required autofocus />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mt-4 flex flex-wrap items-center justify-between gap-3">
            <a href="{{ route('login') }}" class="text-sm text-indigo-700 hover:underline">{{ __('Back to sign in') }}</a>
            <x-primary-button>
                {{ __('Email Password Reset Link') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
