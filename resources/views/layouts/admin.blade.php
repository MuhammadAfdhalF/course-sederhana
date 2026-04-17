<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Admin - Queens English' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 text-gray-800">

    <div class="min-h-screen flex">
        <aside class="w-64 bg-gray-900 text-white p-6">
            <h2 class="text-2xl font-bold mb-6">Admin Panel</h2>
            <nav class="space-y-3">
                <a href="{{ route('admin.dashboard') }}" class="block hover:text-blue-400">Dashboard</a>
                <a href="{{ route('admin.courses.index') }}" class="block hover:text-blue-400">Courses</a>
                <a href="{{ route('admin.modules.index') }}" class="block hover:text-blue-400">Modules</a>
                <a href="/admin/free-tests" class="block hover:text-blue-400">Free Tests</a>
                <a href="/" class="block hover:text-blue-400">Back to Website</a>
            </nav>
        </aside>

        <main class="flex-1 p-6">
            @yield('content')
        </main>
    </div>

</body>

</html>