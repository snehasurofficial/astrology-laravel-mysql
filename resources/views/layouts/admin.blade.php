<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>
    <link rel="stylesheet" href="/css/app.css">
    @livewireStyles
</head>
<body>
    <div class="min-h-screen bg-gray-100">
        @include('livewire.layout.navigation')
        <main class="p-6">
            @yield('content')
        </main>
    </div>
    @livewireScripts
    <script src="/js/app.js"></script>
</body>
</html>
