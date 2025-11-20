<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'My Laravel App')</title>
</head>

<body>
    @include('layouts.components.header')

    @include('layouts.components.sidebar')

    @yield('content')

    @include('layouts.components.footer')
</body>

</html>
