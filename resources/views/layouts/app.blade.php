<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Queens English' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 text-gray-800">

    <nav class="bg-white shadow">
        <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">
            <h1 class="text-xl font-bold text-blue-600">Queens English</h1>
            <div class="space-x-4">
                <a href="/" class="hover:text-blue-600">Home</a>
                <a href="/courses" class="hover:text-blue-600">Courses</a>
                <a href="/free-tests" class="hover:text-blue-600">Free Test</a>
                <a href="/admin" class="hover:text-blue-600">Admin</a>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-4 py-6">
        @yield('content')
    </main>

</body>
</html>