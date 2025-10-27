<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Derecho Laboral - Proyecto</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

    <!-- TailwindCSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(180deg, #fef3f3 0%, #fdece6 100%);
            min-height: 100vh;
        }
        .card {
            background: white;
            border-radius: 1.5rem;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .btn-primary {
            background-color: #000;
            color: white;
            padding: 0.75rem 1.5rem;
            border-radius: 9999px;
            transition: 0.2s;
        }
        .btn-primary:hover {
            background-color: #333;
        }
    </style>
</head>

<body class="flex flex-col items-center">

    <!-- Navbar -->
    <nav class="w-full flex justify-between items-center py-4 px-8">
        <div class="text-xl font-bold">⚖️ DerechoLab</div>
        <div>
            <a href="#" class="mr-4 text-gray-700 hover:text-black font-medium">Inicio</a>
            <a href="#" class="mr-4 text-gray-700 hover:text-black font-medium">Chatbot</a>
            <a href="#" class="text-gray-700 hover:text-black font-medium">Recursos</a>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="text-center mt-12">
        <h1 class="text-5xl font-bold mb-4 text-gray-900">Conocé tus Derechos Laborales</h1>
        <p class="text-lg text-gray-600 mb-8">Aprendé sobre tus derechos, obligaciones y beneficios en el trabajo.</p>
        <a href="#" class="btn-primary">Comenzar</a>
    </section>

    <!-- Cards Section -->
    <section class="mt-16 grid grid-cols-1 md:grid-cols-3 gap-8 max-w-5xl px-8">
        <div class="card p-6 text-center">
            <h3 class="text-xl font-semibold mb-2">👷 Derechos del Trabajador</h3>
            <p class="text-gray-600">Conocé los derechos básicos que te corresponden como empleado.</p>
        </div>
        <div class="card p-6 text-center">
            <h3 class="text-xl font-semibold mb-2">🏢 Obligaciones del Empleador</h3>
            <p class="text-gray-600">Descubrí las responsabilidades que debe cumplir quien te contrata.</p>
        </div>
        <div class="card p-6 text-center">
            <h3 class="text-xl font-semibold mb-2">💬 Chat Legal</h3>
            <p class="text-gray-600">Consultá a nuestro asistente tus dudas sobre derecho laboral.</p>
        </div>
    </section>

    <!-- Footer -->
    <footer class="mt-20 mb-6 text-gray-500 text-sm">
        Proyecto de Producción Digital - Derecho Laboral © 2025 | Almada - Puczko - Levy - Sedoff
    </footer>

</body>
</html>
