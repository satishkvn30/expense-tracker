<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    @vite(['resources/css/content.css'])
</head>
<body>
    <nav>
       <a href="">dashboard</a>
    </nav>
    <h2>See yourself</h2>
    @yield('content')
</body>
</html>
