<section>
    <header>
        <h2 class="profile-section-title">
            {{ __('Update Password') }}
        </h2>

        <p class="profile-description">
            {{ __('Ensure your account is using a long, random password to stay secure.') }}
            @if ($user->isAdmin())
                {{ __('Admin passwords cannot be changed or reset.') }}
            @endif
        </p>
    </header>

    @unless ($user->isAdmin())
    <form method="post" action="{{ route('password.update') }}" class="profile-form">
        @csrf
        @method('put')

        <div>
            <x-input-label for="update_password_current_password" :value="__('Current Password')" />
            <x-text-input id="update_password_current_password" name="current_password" type="password"
                class="form-input-block" autocomplete="current-password" />
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="input-error-spacing" />
        </div>

        <div>
            <x-input-label for="update_password_password" :value="__('New Password')" />
            <x-text-input id="update_password_password" name="password" type="password" class="form-input-block"
                autocomplete="new-password" />
            <x-input-error :messages="$errors->updatePassword->get('password')" class="input-error-spacing" />
        </div>

        <div>
            <x-input-label for="update_password_password_confirmation" :value="__('Confirm Password')" />
            <x-text-input id="update_password_password_confirmation" name="password_confirmation" type="password"
                class="form-input-block" autocomplete="new-password" />
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')"
                class="input-error-spacing" />
        </div>

        <div class="profile-actions">
            <x-primary-button>{{ __('Save') }}</x-primary-button>

            @if (session('status') === 'password-updated')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)"
                    class="profile-saved">{{ __('Saved.') }}</p>
            @endif
        </div>
    </form>
    @endunless
</section>