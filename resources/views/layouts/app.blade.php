<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Confess.in')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;600;700&display=swap" rel="stylesheet">
</head>

<body class="text-gray-700">


    @include('components.navbar')

    <div class="flex pt-24 px-6 max-w-7xl mx-auto gap-8">


        @include('components.sidebar')


        <main class="flex-1 space-y-6 pb-20">
            @yield('content')
        </main>


        @include('components.rightbar')

    </div>
    @include('components.footer')

    @stack('scripts')
</body>

</html>
