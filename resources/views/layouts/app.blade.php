<!DOCTYPE html>
<html lang="nl">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- OWASP A01 / A05: CSRF Meta Tag --}}
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>MovieApp</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <script src="https://unpkg.com/htmx.org@2.0.11"></script>
</head>

<!-- Cross-Site Request Forgery oftwel vervalsing van requests -->


<!-- OWASP A01 (Broken Access Control) -->
<!-- ik stuur een X-CSRF-TOKEN mee met elk HTMX-verzoek tegen csrf-aanvallen -->

<!-- OWASP A05 (Security Misconfiguration) -->
<!-- htmx is secure by default en gebruik dus nergens @csrf -->

{{-- hx-headers injecteert automatisch de X-CSRF-TOKEN in elk uitgaand HTMX-verzoek --}}
{{-- Dankzij overerving geldt dit voor ALLE HTMX-knoppen/formulieren --}}
<!-- AJAX requests worden verstuurd door HTMX  -->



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
            <!-- placeholder voor de blade pagina's -->
            {{ $slot }}
        </main>
    </div>
</body>

</html>