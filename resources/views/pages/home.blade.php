<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Derecho Laboral - Proyecto</title>

  <!-- Fuente moderna -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

  <!-- TailwindCSS -->
  <script src="https://cdn.tailwindcss.com"></script>

  <style>
    body {
      font-family: 'Inter', sans-serif;
      background: linear-gradient(180deg, #fef3f3 0%, #fdece6 100%);
      min-height: 100vh;
    }

    .gradient-box {
      background: linear-gradient(180deg, #ffe8e6 0%, #fdecea 100%);
      background-image: linear-gradient(180deg, #ffe8e6 0%, #fdecea 100%), 
                        linear-gradient(90deg, rgba(255,255,255,0.2) 1px, transparent 1px),
                        linear-gradient(rgba(255,255,255,0.2) 1px, transparent 1px);
      background-size: 100% 100%, 40px 40px, 40px 40px;
      border-radius: 1.5rem;
      box-shadow: 0 4px 20px rgba(0,0,0,0.05);
    }

    .panel {
      background: white;
      border-radius: 1.5rem;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }

    .btn-black {
      background-color: #000;
      color: white;
      padding: 0.75rem 1.5rem;
      border-radius: 9999px;
      font-weight: 600;
      transition: 0.2s;
    }

    .btn-black:hover {
      background-color: #333;
    }

    .info-card {
      border: 1px solid #f0f0f0;
      border-radius: 1rem;
      padding: 1.5rem;
      text-align: center;
      transition: 0.3s;
    }

    .info-card:hover {
      transform: translateY(-4px);
      box-shadow: 0 4px 10px rgba(0,0,0,0.05);
    }
  </style>
</head>

<body class="flex flex-col items-center">

  <!-- NAV -->
  <nav class="w-full flex justify-between items-center py-4 px-8">
    <div class="text-xl font-bold">⚖️ DerechoLab</div>
    <div>
      <a href="#" class="mr-4 text-gray-700 hover:text-black font-medium">Inicio</a>
      <a href="#" class="mr-4 text-gray-700 hover:text-black font-medium">Chatbot</a>
      <a href="#" class="text-gray-700 hover:text-black font-medium">Recursos</a>
    </div>
  </nav>

  <!-- HERO / HEADER -->
  <section class="gradient-box w-11/12 md:w-3/4 mt-8 py-16 px-6 text-center">
    <div class="inline-block bg-white/70 text-gray-800 text-sm font-semibold px-3 py-1 rounded-full mb-4 shadow-sm">
      Nueva herramienta educativa
    </div>
    <h1 class="text-5xl font-bold mb-4 text-gray-900">Conocé tus Derechos Laborales con DerechoLab</h1>
    <p class="text-lg text-gray-700 mb-8 max-w-2xl mx-auto">
      Accedé a información clara sobre leyes laborales, contratos, licencias, despidos y más.  
      Aprendé de manera simple y chateá con nuestro asistente legal virtual.
    </p>
    <div class="flex justify-center gap-4">
      <a href="#" class="btn-black">Iniciar Chat</a>
      <a href="#" class="border border-gray-300 rounded-full px-6 py-3 font-semibold hover:bg-gray-100 transition">
        Ver Información
      </a>
    </div>
  </section>

  <!-- PANEL DE INFORMACIÓN -->
  <section class="panel w-11/12 md:w-4/5 -mt-10 py-10 px-6 grid grid-cols-1 md:grid-cols-4 gap-6">
    <div class="info-card">
      <h3 class="text-xl font-semibold mb-2">👷 Derechos</h3>
      <p class="text-gray-600">Conocé tus derechos fundamentales como trabajador.</p>
    </div>
    <div class="info-card">
      <h3 class="text-xl font-semibold mb-2">🏢 Obligaciones</h3>
      <p class="text-gray-600">Enterate de las responsabilidades del empleador.</p>
    </div>
    <div class="info-card">
      <h3 class="text-xl font-semibold mb-2">⚖️ Leyes Clave</h3>
      <p class="text-gray-600">Consultá las leyes laborales más importantes.</p>
    </div>
    <div class="info-card">
      <h3 class="text-xl font-semibold mb-2">💬 Chatbot</h3>
      <p class="text-gray-600">Hablá con nuestro asistente sobre tus dudas laborales.</p>
    </div>
  </section>

  <!-- FOOTER -->
  <footer class="mt-16 mb-6 text-gray-500 text-sm">
    Proyecto de Producción Digital - Derecho Laboral © 2025 | Almada - Puczko - Levy - Sedoff
  </footer>

  <section class="mt-24 w-full bg-white py-24">
  <div class="w-11/12 md:w-3/4 mx-auto text-center">
    <h2 class="text-3xl font-bold mb-8">Informacion</h2>
    <p class="text-gray-600 mb-10">
      Informacion importante para aprender sobre el Derecho Laboral Argentino.
    </p>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
      <div class="border rounded-xl p-6 shadow-sm">
        <h3 class="font-semibold text-lg mb-2">Licencias</h3>
        <p class="text-gray-600 mb-3">
            Los trabajadores tienen derecho a descansos pagos que protegen su salud física y mental.
        </p>

    <ul class="list-disc list-inside text-gray-600 mb-4">
        <li><strong>Vacaciones:</strong> 14 a 35 días según la antigüedad.</li>
        <li><strong>Maternidad:</strong> 45 días antes y después del parto, con estabilidad laboral.</li>
        <li><strong>Licencias especiales:</strong> nacimiento (2 días), matrimonio (10), fallecimiento (1–3), exámenes (hasta 10 por año).</li>
    </ul>

    <p class="text-gray-600">
        Algunos convenios pueden ampliar estos beneficios.
    </p>
      </div>

      <div class="border rounded-xl p-6 shadow-sm">
        <h3 class="font-semibold text-lg mb-2">Marco Legal</h3>
        <p><strong>Contrato de Trabajo y relación laboral.</strong></p>
        <p>La relación laboral existe cuando una persona trabaja para otra bajo dependencia y recibe remuneración. 
            Puede ser jurídica (cumplir órdenes), económica (beneficio del empleador) o técnica (seguir procedimientos). 
            Los contratos son normalmente indefinidos con un período de prueba de 3 meses. 
            La jornada máxima es 8 horas diarias o 48 semanales. 
            Jóvenes de 14 a 16 años pueden trabajar en empresas familiares bajo ciertas condiciones. 
            En caso de despido se requiere preaviso e indemnización según antigüedad y conceptos legales.</p>
      </div>

      <div class="border rounded-xl p-6 shadow-sm">
        <h3 class="font-semibold text-lg mb-2">Collaborate</h3>
        <p class="text-gray-500">Keep your team aligned with comments and mentions.</p>
      </div>
    </div>
  </div>
</section>


</body>
</html>
