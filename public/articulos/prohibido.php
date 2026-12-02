<?php
http_response_code(403);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <!-- CDN Tailwind css -->
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <title>403 - Acceso denegado</title>
</head>

<body class="min-h-screen bg-slate-950 flex items-center justify-center px-6">

    <main class="w-full max-w-lg text-center">

        <!-- Icono -->
        <div class="flex justify-center mb-8">
            <div class="relative flex items-center justify-center w-24 h-24 rounded-3xl bg-red-500/10 border border-red-500/20">
                <svg xmlns="http://www.w3.org/2000/svg"
                     class="w-12 h-12 text-red-400"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke="currentColor"
                     stroke-width="1.5">
                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 4.5h.008v.008H12v-.008z"/>
                </svg>
            </div>
        </div>

        <!-- Código -->
        <h1 class="text-8xl font-black tracking-tighter text-white mb-3">
            403
        </h1>

        <div class="w-16 h-1 bg-red-500 rounded-full mx-auto mb-8"></div>

        <!-- Mensaje -->
        <h2 class="text-2xl font-semibold text-white mb-3">
            Acceso denegado
        </h2>

        <p class="text-slate-400 text-base leading-relaxed mb-9">
            Lo sentimos, no tienes los permisos necesarios para acceder
            a esta página. Si crees que se trata de un error,
            contacta con el administrador.
        </p>

        <!-- Botón -->
        <a href="admin.php"
           class="inline-flex items-center justify-center gap-3 px-7 py-3.5
                  bg-indigo-600 hover:bg-indigo-500
                  text-white font-semibold rounded-xl
                  shadow-lg shadow-indigo-600/20
                  transition-all duration-300
                  hover:-translate-y-1">

            <svg xmlns="http://www.w3.org/2000/svg"
                 class="w-5 h-5"
                 fill="none"
                 viewBox="0 0 24 24"
                 stroke="currentColor"
                 stroke-width="2">
                <path stroke-linecap="round"
                      stroke-linejoin="round"
                      d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>

            Volver al panel de administración
        </a>

        <!-- Pie -->
        <div class="mt-16 pt-6 border-t border-slate-800">
            <p class="text-xs text-slate-600 tracking-wide">
                ERROR 403 · FORBIDDEN
            </p>
        </div>

    </main>

</body>
</html>
