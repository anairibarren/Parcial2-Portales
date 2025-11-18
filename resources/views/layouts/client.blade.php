<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Cliente</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 font-sans">
    <header class="bg-[#2A4691] text-white p-4">
        <h1>Panel Cliente</h1>
    </header>

    <main class="p-6">
        @yield('content')
    </main>
</body>
</html>
