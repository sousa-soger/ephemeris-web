@props(['title' => 'Ephemeris'])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ $title }} | {{ config('app.name', 'Ephemeris') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

        <script>
            (function() {
                var stored = null;

                try {
                    stored = localStorage.getItem('theme');
                } catch (error) {
                    stored = null;
                }

                var dark = stored
                    ? stored === 'dark'
                    : window.matchMedia('(prefers-color-scheme: dark)').matches;

                if (dark) document.documentElement.classList.add('dark');
                document.documentElement.dataset.theme = dark ? 'dark' : 'light';
            })();
        </script>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-background text-foreground antialiased">
        <div class="flex h-screen w-full overflow-hidden bg-background text-foreground">
            @include('partials.layout.sidebar')

            <div class="flex min-w-0 flex-1 flex-col overflow-hidden">
                @include('partials.layout.topbar')

                <main class="fade-in flex-1 overflow-y-auto">
                    {{ $slot }}
                </main>
            </div>
        </div>
    </body>
</html>
