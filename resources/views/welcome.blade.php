<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Orby</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Poppins', 'sans-serif'],
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-[#2A4691] flex items-center justify-center min-h-screen font-sans">

    <div class="text-center">
        <img src="{{ asset('mini-logo blanco.png') }}" alt="Orby Logo" class="mx-auto mb-12 w-64 h-auto">

        <div class="space-y-4">
            <a href="{{ route('register') }}"
               class="block px-10 py-4 bg-[#F4EFEB] text-[#2A4691] font-500 rounded-full text-lg hover:underline transition">
               Registrarse
            </a>

            <a href="{{ route('login') }}"
               class="block px-10 py-4 border-2 border-[#F4EFEB] text-[#F4EFEB] font-500 rounded-full text-lg hover:underline transition">
               Iniciar sesión
            </a>
        </div>
    </div>

</body>
</html>
