<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Sistema de Tickets</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #f5f3ef;
            color: #2c2418;
        }

        /* Cores personalizadas - Vibe Biblioteca */
        :root {
            --bg-primary: #f5f3ef;
            --bg-card: #ffffff;
            --text-primary: #2c2418;
            --text-secondary: #6b5b4a;
            --accent-warm: #d4a373;
            --accent-terracotta: #cc8b5c;
            --accent-sage: #8a9b6e;
            --accent-clay: #b07d5e;
            --border-light: #e8e2d9;
            --hover-bg: #faf8f5;
            --shadow-sm: 0 1px 2px 0 rgb(0 0 0 / 0.05);
            --shadow-md: 0 4px 6px -1px rgb(0 0 0 / 0.05);
            --shadow-lg: 0 10px 15px -3px rgb(0 0 0 / 0.05);
        }

        /* Quebra de palavras */
        .break-words {
            word-wrap: break-word;
            word-break: break-word;
            overflow-wrap: break-word;
        }

        .whitespace-pre-wrap {
            white-space: pre-wrap;
        }

        /* Scrollbar personalizada */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }

        ::-webkit-scrollbar-track {
            background: #e8e2d9;
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb {
            background: #d4a373;
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #cc8b5c;
        }

        /* Animações */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .animate-fade-in {
            animation: fadeIn 0.3s ease-out;
        }
    </style>
</head>
<body class="bg-[#f5f3ef]">
    <nav class="bg-white/80 backdrop-blur-sm border-b border-[#e8e2d9] sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center space-x-8">
                    <!-- Logo -->
                    <div class="flex items-center space-x-2">
                        <div class="w-8 h-8 bg-gradient-to-br from-[#d4a373] to-[#cc8b5c] rounded-lg flex items-center justify-center">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                            </svg>
                        </div>
                        <h1 class="text-xl font-semibold text-[#2c2418] tracking-tight">TicketSystem</h1>
                    </div>

                    <!-- Nav Links -->
                    <div class="hidden sm:flex space-x-1">
                        <a href="{{ route('tickets.index') }}" class="px-3 py-2 text-sm font-medium text-[#6b5b4a] hover:text-[#2c2418] hover:bg-[#faf8f5] rounded-lg transition-all duration-200">
                            Tickets
                        </a>
                        @if(auth()->user()->is_operator)
                            <a href="{{ route('entities.index') }}" class="px-3 py-2 text-sm font-medium text-[#6b5b4a] hover:text-[#2c2418] hover:bg-[#faf8f5] rounded-lg transition-all duration-200">
                                Entidades
                            </a>
                            <a href="{{ route('contacts.index') }}" class="px-3 py-2 text-sm font-medium text-[#6b5b4a] hover:text-[#2c2418] hover:bg-[#faf8f5] rounded-lg transition-all duration-200">
                                Contactos
                            </a>
                            <a href="{{ route('inboxes.index') }}" class="px-3 py-2 text-sm font-medium text-[#6b5b4a] hover:text-[#2c2418] hover:bg-[#faf8f5] rounded-lg transition-all duration-200">
                                Inboxes
                            </a>
                        @endif
                    </div>
                </div>

                <!-- User Menu -->
                <div class="flex items-center space-x-4">
                    <div class="flex items-center space-x-2">
                        <div class="w-8 h-8 bg-gradient-to-br from-[#d4a373] to-[#cc8b5c] rounded-full flex items-center justify-center text-white text-sm font-medium">
                            {{ substr(auth()->user()->name, 0, 1) }}
                        </div>
                        <span class="text-sm text-[#2c2418] font-medium hidden sm:block">{{ auth()->user()->name }}</span>
                    </div>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="text-sm text-[#6b5b4a] hover:text-[#cc8b5c] transition-colors duration-200">
                            Sair
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto py-8 sm:px-6 lg:px-8 animate-fade-in">
        @if(session('success'))
            <div class="mb-6 bg-[#8a9b6e]/10 border border-[#8a9b6e]/30 text-[#8a9b6e] px-4 py-3 rounded-xl relative backdrop-blur-sm">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-6 bg-[#cc8b5c]/10 border border-[#cc8b5c]/30 text-[#cc8b5c] px-4 py-3 rounded-xl relative backdrop-blur-sm">
                {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>
