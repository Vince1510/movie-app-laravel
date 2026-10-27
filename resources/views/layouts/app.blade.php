<!DOCTYPE html>
<html lang="nl">

<head>
    <meta charset="utf-8">
    <!-- CSRF TOken voor HTMX -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>MovieApp</title>

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- HTMX -->
    <script src="https://unpkg.com/htmx.org@2.0.11"></script>
</head>

<body class="app-body">
    <noscript>
        <p role="alert">JavaScript is vereist voor interactieve acties op deze pagina. Schakel JavaScript in en laad de
            pagina opnieuw.</p>
    </noscript>

    <div class="app-shell">
        @include('layouts.navigation')

        @isset($header)
            <header class="app-header">
                <div class="app-header-inner">
                    {{ $header }}
                </div>
            </header>
        @endisset

        <main>
            {{ $slot }}
        </main>
    </div>

    <script>
        document.body.addEventListener('htmx:configRequest', (evt) => {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            if (csrfToken) {
                evt.detail.headers['X-CSRF-TOKEN'] = csrfToken;
            }
        });
    </script>
</body>

</html>