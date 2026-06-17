<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'AI Text Optimizer')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full flex flex-col bg-gradient-to-br from-slate-50 to-slate-200 text-slate-800 font-sans antialiased">
    <header class="px-4 py-4 text-center text-sm text-slate-400">
        Header
    </header>

    <div class="flex-1 px-4 py-6">
        @yield('content')
    </div>

    <footer class="px-4 py-6 text-center text-xs text-slate-400">
        Footer
    </footer>
</body>
</html>
