<!DOCTYPE html>
<html lang="nl">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>MovieApp</title>


    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="guest-body">
    <div class="guest-shell">
        <div>
            <a href="/">
                <x-application-logo class="guest-logo" />
            </a>
        </div>

        <div class="guest-panel">
            {{ $slot }}
        </div>
    </div>
</body>

</html>