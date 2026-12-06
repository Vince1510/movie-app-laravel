<section>
    <header>
        <h2 class="profile-section-title">
            {{ __('Profile Information') }}
        </h2>

        @if ($user->isAdmin())
            <p class="profile-description">
                {{ __('Your profile information and email address are read-only and cannot be changed.') }}
            </p>
        @else
            <p class="profile-description">
                {{ __("Update your account's profile information and email address.") }}
            </p>
        @endif
    </header>

    @if ($user->isAdmin())
        <dl class="mt-6 space-y-6">
            <div>
                <dt class="input-label">{{ __('Name') }}</dt>
                <dd class="mt-1 text-sm font-medium text-zinc-100">{{ $user->name }}</dd>
            </div>

            <div>
                <dt class="input-label">{{ __('Email') }}</dt>
                <dd class="mt-1 text-sm font-medium text-zinc-100">{{ $user->email }}</dd>
            </div>
        </dl>
    @else
        <form id="send-verification" method="post" action="{{ route('verification.send') }}">
            @csrf
        </form>

        <form method="post" action="{{ route('profile.update') }}" class="profile-form">
            @csrf
            @method('patch')

            <div>
                <x-input-label for="name" :value="__('Name')" />
                <x-text-input id="name" name="name" type="text" class="form-input-block"
                    :value="old('name', $user->name)" required autofocus autocomplete="name" />
                <x-input-error class="input-error-spacing" :messages="$errors->get('name')" />
            </div>

            <div>
                <x-input-label for="email" :value="__('Email')" />
                <x-text-input id="email" name="email" type="email" class="form-input-block"
                    :value="old('email', $user->email)" required autocomplete="username" />
                <x-input-error class="input-error-spacing" :messages="$errors->get('email')" />

                @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && !$user->hasVerifiedEmail())
                    <div>
                        <p class="profile-unverified-copy">
                            {{ __('Your email address is unverified.') }}

                            <button form="send-verification" class="profile-verify-link">
                                {{ __('Click here to re-send the verification email.') }}
                            </button>
                        </p>

                        @if (session('status') === 'verification-link-sent')
                            <p class="profile-success">
                                {{ __('A new verification link has been sent to your email address.') }}
                            </p>
                        @endif
                    </div>
                @endif
            </div>

            <div class="profile-actions">
                <x-primary-button>{{ __('Save') }}</x-primary-button>

                @if (session('status') === 'profile-updated')
                    <p x-data="{ show: true }" x-show="show" x-transition
                        x-init="setTimeout(() => show = false, 2000)" class="profile-saved">{{ __('Saved.') }}</p>
                @endif
            </div>
        </form>
    @endif
</section>