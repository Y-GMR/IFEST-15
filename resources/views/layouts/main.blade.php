<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>IFEST #14 | @yield('title')</title>
    <link rel="icon" href="/assets/logo_ifest.png" type="image/png" />
    @vite('resources/css/app.css')
    @vite('resources/js/app.js')

</head>

<body class="bg-white">
    @include('partials.navbar')

    <div class="mt-20">
        @yield('content')
    </div>

    @include('partials.footer')

</body>

</html>
