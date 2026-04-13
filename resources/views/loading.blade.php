<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased min-h-screen bg-slate-900 text-slate-100 flex flex-col items-center justify-center p-6">
        <div class="flex flex-col items-center gap-6">
            <div class="h-12 w-12 rounded-full border-2 border-slate-600 border-t-indigo-400 animate-spin"></div>
            <div class="text-center space-y-1">
                <p class="text-lg font-medium tracking-tight">EMI Manager</p>
                <p class="text-sm text-slate-400">Hang on…</p>
            </div>
        </div>

        <script>
            setTimeout(function () {
                window.location.href = @json($redirectUrl);
            }, 850);
        </script>
    </body>
</html>
