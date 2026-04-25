<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Blog</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <nav>
        <a href="{{ route('home') }}">Home</a> | 
        <a href="{{ route('posts.create') }}">New Post</a>
    </nav>
    <hr>
    @yield('content')
</body>
</html>