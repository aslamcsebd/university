<x-university.layout title="Login" :portal="true">
    <div class="login-shell">
        <div class="login-visual" aria-hidden="true">
            <x-university.photo name="campus" sizes="50vw" class="login-image" />
            <div class="login-caption">
                <span class="eyebrow">Smart University</span>
                <p>Your campus,<br>connected.</p>
            </div>
        </div>
        <section class="login-panel" aria-labelledby="login-title">
            <div class="login-content">
                <p class="eyebrow">University portal</p>
                <h1 id="login-title">Login</h1>
                <p class="login-intro">Sign in with your university account.</p>

                @if (session('status'))
                    <p class="form-message" role="status">{{ session('status') }}</p>
                @endif

                <form method="POST" action="{{ route('login') }}" class="login-form">
                    @csrf
                    @if ($demoAccounts)
                        <fieldset class="demo-accounts" aria-describedby="demo-accounts-help" data-demo-accounts hidden>
                            <legend>Local demo accounts</legend>
                            <p id="demo-accounts-help">Choose a seeded account to fill in its login details.</p>
                            <div class="demo-account-grid">
                                @foreach ($demoAccounts as $account)
                                    <button type="button" aria-pressed="false" data-demo-email="{{ $account['email'] }}" data-demo-password="{{ $account['password'] }}">{{ $account['label'] }}</button>
                                @endforeach
                            </div>
                        </fieldset>
                    @endif
                    <div class="form-field">
                        <label for="email">Email address</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
                        @error('email')
                            <p class="field-error" id="email-error" role="alert">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="form-field">
                        <label for="password">Password</label>
                        <div class="password-field">
                            <input id="password" name="password" type="password" autocomplete="current-password" required @error('password') aria-invalid="true" aria-describedby="password-error" @enderror>
                            <button type="button" aria-controls="password" data-password-toggle hidden>Show</button>
                        </div>
                        @error('password')
                            <p class="field-error" id="password-error" role="alert">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="login-options">
                        <label class="remember-option"><input type="checkbox" name="remember" @checked(old('remember'))> Remember me</label>
                        @if (Route::has('password.request'))
                            <a class="text-link" href="{{ route('password.request') }}">Forgot password?</a>
                        @endif
                    </div>
                    <button type="submit" class="button button--primary">Sign in <span aria-hidden="true">↗</span></button>
                </form>
            </div>
        </section>
    </div>
</x-university.layout>
