<!DOCTYPE html>
<html>
<head>
    <title>@yield('title')</title>
</head>
<body>
    @include('navbar')
    <main>
        @yield('content')
    </main>
</body>
</html>
