<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laravel') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=bebas-neue:400|instrument-sans:400,600" rel="stylesheet" />

    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            background: radial-gradient(circle at center, #2d004d 0%, #05000a 100%);
            font-family: 'Instrument Sans', sans-serif;
            overflow: hidden;
        }
        .retro-title {
            font-family: 'Bebas Neue', cursive;
            letter-spacing: 2px;
            text-shadow: 3px 3px 0px #ff007a, 6px 6px 0px #00f2ff;
        }
        .neon-border {
            box-shadow: 0 0 10px #ff007a, inset 0 0 5px #ff007a;
            border: 1px solid #ff007a;
        }
        .neon-text-cyan {
            color: #00f2ff;
            text-shadow: 0 0 5px #00f2ff;
        }
        .glow-hover:hover {
            box-shadow: 0 0 20px #00f2ff;
            background-color: #00f2ff;
            color: #000;
        }
    </style>
</head>
<body class="text-white min-h-screen flex flex-col items-center justify-center p-6">

    <header class="fixed top-0 w-full max-w-7xl flex justify-end items-center p-8">
        @if (Route::has('login'))
            <nav class="flex gap-8 items-center">
                @auth
                    <a href="{{ url('/dashboard') }}" class="neon-text-cyan uppercase tracking-widest text-sm font-semibold">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="text-gray-400 hover:text-white uppercase tracking-widest text-sm transition">Log in</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="neon-border px-8 py-2 rounded-full uppercase tracking-widest text-sm font-semibold glow-hover transition">
                            Register
                        </a>
                    @endif
                @endauth
            </nav>
        @endif
    </header>

    <main class="text-center relative z-10">
        <div class="relative inline-block mb-6">
            <h1 class="retro-title text-8xl md:text-9xl uppercase italic">
                {{ config('app.name') }}
            </h1>
        </div>
        
        <p class="text-cyan-300 tracking-[0.4em] uppercase text-[10px] md:text-xs opacity-70">
            RE-ESTABLISHING THE SOVIET UNION CAN BRING BACK DISCO
        </p>
    </main>

    <div class="fixed bottom-0 w-full h-[40vh] opacity-30 pointer-events-none" 
         style="background: linear-gradient(transparent, #ff007a); transform: perspective(500px) rotateX(60deg); background-size: 40px 40px; background-image: linear-gradient(to right, #ff007a 1px, transparent 1px), linear-gradient(to bottom, #ff007a 1px, transparent 1px);">
    </div>

</body>
</html>