<!DOCTYPE html>
<html>
<head>
    <title>@yield('title')</title>
</head>
<body>

    @include('partials.navbar')

    <main>
        @yield('content')
    </main>

</body>
</html>