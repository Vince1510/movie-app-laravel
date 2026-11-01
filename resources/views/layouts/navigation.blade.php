<nav class="site-navigation">
    <!-- Primary Navigation Menu -->
    <div class="site-navigation-container">
        <div class="site-navigation-row">
            <div class="site-navigation-group">
                <a href="{{ route('home') }}" class="site-brand">
                    MovieApp
                </a>

                <a href="{{ route('library.index') }}" class="site-navigation-link">
                    Mijn Lijst
                </a>

                {{-- Rollen & Rechten: beheerlink uitsluitend renderen voor gebruikers met admin-rol --}}
                @auth
                    @if(auth()->user()->is_admin)
                        <a href="{{ route('admin.movies.index') }}" class="site-navigation-link">
                            Admin Scherm
                        </a>
                    @endif
                @endauth
            </div>

            <!-- Settings Dropdown (Desktop) -->
            <div class="site-navigation-actions">
                @auth
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button class="site-navigation-trigger">
                                <div>{{ Auth::user()->name }}</div>

                                <div class="site-navigation-chevron-wrap">
                                    <svg class="site-navigation-chevron" xmlns="http://www.w3.org/2000/svg"
                                        viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                            clip-rule="evenodd" />
                                    </svg>
                                </div>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <x-dropdown-link :href="route('profile.edit')">
                                {{ __('Profiel') }}
                            </x-dropdown-link>

                            {{-- OWASP CSRF: uitloggen vereist POST met @csrf token --}}
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault(); this.closest('form').submit();">
                                    {{ __('Uitloggen') }}
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                @else
                    <div class="site-navigation-guest-links">
                        <a href="{{ route('login') }}" class="site-navigation-guest-link">Inloggen</a>
                        <a href="{{ route('register') }}" class="site-navigation-guest-link">Registreren</a>
                    </div>
                @endauth
            </div>
        </div>
    </div>

</nav>