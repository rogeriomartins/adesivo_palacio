<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Controle de Acesso - Palácio</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                    colors: {
                        alagoas: {
                            blue: '#0054a6', // Azul da bandeira
                            red: '#e30613',  // Vermelho da bandeira
                            light: '#f3f4f6',
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-50 h-screen flex flex-col items-center justify-center text-gray-800">

    <div class="absolute inset-0 z-0 overflow-hidden">
        <div class="absolute -top-40 -right-40 w-96 h-96 bg-blue-100 rounded-full blur-3xl opacity-50"></div>
        <div class="absolute top-40 -left-20 w-72 h-72 bg-red-50 rounded-full blur-3xl opacity-50"></div>
    </div>

    <div class="relative z-10 w-full max-w-md bg-white rounded-2xl shadow-xl border border-gray-100 p-8 text-center animate-fade-in-up">
        
        <div class="mb-8 flex justify-center">
<img src="{{ asset('img/logo.png') }}" 
     alt="Logo do Sistema" 
     class="h-32 w-auto mx-auto mb-6 object-contain drop-shadow-md hover:scale-105 transition-transform duration-300">
        </div>

        <h1 class="text-2xl font-bold text-gray-900 mb-2">Central de Sistemas GSI</h1>
        <p class="text-gray-500 mb-8">Palácio República dos Palmares</p>

        <a href="/admin" 
           class="group relative w-full flex justify-center py-3 px-4 border border-transparent text-sm font-medium rounded-lg text-white bg-gradient-to-r from-blue-600 to-blue-800 hover:from-blue-700 hover:to-blue-900 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 shadow-lg hover:shadow-xl transition-all duration-200 transform hover:-translate-y-0.5">
            <span class="absolute left-0 inset-y-0 flex items-center pl-3">
                <svg class="h-5 w-5 text-blue-300 group-hover:text-blue-100 transition-colors" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                  <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd" />
                </svg>
            </span>
            Acessar Sistema Administrativo
        </a>

        <div class="mt-8 text-xs text-gray-400">
            &copy; {{ date('Y') }} Governo do Estado de Alagoas.<br>
            Desenvolvido pelo núcleo de inteligencia do GSI <br>(TC Cesar, 2ºSGT Moraes, 3º SGT Rosane e 3º SGT R. Martins).
        </div>
    </div>

    <style>
        /* Animação suave de entrada */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translate3d(0, 20px, 0);
            }
            to {
                opacity: 1;
                transform: translate3d(0, 0, 0);
            }
        }
        .animate-fade-in-up {
            animation: fadeInUp 0.6s ease-out forwards;
        }
    </style>
</body>
</html>