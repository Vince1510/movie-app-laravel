<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="auth-status-spacing" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="form-input-block" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="input-error-spacing" />
        </div>

        <!-- Password -->
        <div class="auth-field-spacing">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="form-input-block"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="input-error-spacing" />
        </div>

        <!-- Remember Me -->
        <div class="auth-checkbox-row">
            <label for="remember_me" class="auth-checkbox-label">
                <input id="remember_me" type="checkbox" class="auth-checkbox" name="remember">
                <span class="auth-checkbox-copy">{{ __('Remember me') }}</span>
            </label>
        </div>

        <div class="auth-actions">
            @if (Route::has('password.request'))
                <a class="link-muted-focus" href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif

            <x-primary-button class="button-spacing">
                {{ __('Log in') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
