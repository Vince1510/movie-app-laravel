<x-app-layout>

    <div class="profile-page">
        <div class="profile-content">
            <div class="profile-panel">
                <div class="profile-panel-content">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            @unless ($user->isAdmin())
                <div class="profile-panel">
                    <div class="profile-panel-content">
                        @include('profile.partials.update-password-form')
                    </div>
                </div>

                <div class="profile-panel">
                    <div class="profile-panel-content">
                        @include('profile.partials.delete-user-form')
                    </div>
                </div>
            @endunless
        </div>
    </div>
</x-app-layout>