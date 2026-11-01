<!DOCTYPE html>
<html lang="nl">

<head>
    <meta charset="utf-8">
    {{-- OWASP CSRF Protection: CSRF-token meta tag --}}
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>MovieApp</title>

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- HTMX -->
    <script src="https://unpkg.com/htmx.org@2.0.11"></script>
</head>

{{-- OWASP CSRF Protection: koppelt Laravel CSRF-token automatisch aan alle uitgaande HTMX requests --}}

<body class="app-body" hx-headers='{"X-CSRF-TOKEN": "{{ csrf_token() }}"}'>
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
</body>

</html>