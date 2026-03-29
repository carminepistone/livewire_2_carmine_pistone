<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Homepage</title>
    
    @vite (['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    
</head>


<body>

    
    <x-navbar></x-navbar>

    <div class="container mt-3">

        @if (session('success'))
            <div class="alert alert-success" role="alert">
                ✅ {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger" role="alert">
                {{ session('error') }}
            </div>
        @endif

        @if (session('info'))
            <div class="alert alert-info" role="alert">
                {{ session('info') }}
            </div>
        @endif

        @if (session('warning'))
            <div class="alert alert-warning" role="alert">
                {{ session('warning') }}
            </div>
        @endif

    </div>

    {{ $slot }}



    @livewireScripts
</body>
</html>
