<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'FORJA — Entrena a tu manera')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-stone-50 text-stone-950 antialiased">
    <div class="bg-lime-300 px-4 py-2 text-center text-xs font-bold uppercase tracking-[0.16em] text-stone-950">
        Equipo, ropa y nutrición para tu próximo entrenamiento
    </div>

    <header class="bg-stone-950 text-white">
        <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-5 px-5 py-5 lg:px-8">
            <a href="{{ route('catalog.index') }}" class="text-2xl font-black tracking-[0.18em]">FORJA<span class="text-lime-300">.</span></a>

            <nav class="flex flex-wrap items-center gap-4 text-sm font-semibold text-stone-200 sm:gap-6">
                <a href="{{ route('catalog.index') }}" class="transition hover:text-lime-300">Tienda</a>
                @auth
                    <a href="{{ route('orders.index') }}" class="transition hover:text-lime-300">Mis pedidos</a>
                    <a href="{{ route('profile.edit') }}" class="transition hover:text-lime-300">Mi cuenta</a>
                    <a href="{{ route('cart.index') }}" class="rounded-full border border-stone-700 px-4 py-2 transition hover:border-lime-300 hover:text-lime-300">Carrito</a>
                    @if (auth()->user()->is_admin)
                        <a href="{{ url('/admin') }}" class="text-lime-300 transition hover:text-white">Admin</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="text-stone-400 transition hover:text-white" type="submit">Salir</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="transition hover:text-lime-300">Entrar</a>
                    <a href="{{ route('register') }}" class="rounded-full bg-lime-300 px-4 py-2 text-stone-950 transition hover:bg-lime-200">Crear cuenta</a>
                @endauth
            </nav>
        </div>
    </header>

    @if (session('status') || session('error') || $errors->any())
        <div class="mx-auto mt-5 max-w-7xl space-y-3 px-5 lg:px-8">
            @if (session('status'))
                <div role="status" class="rounded-xl border border-lime-300 bg-lime-50 px-4 py-3 text-sm text-stone-800">{{ session('status') }}</div>
            @endif
            @if (session('error'))
                <div role="alert" class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">{{ session('error') }}</div>
            @endif
            @if ($errors->any())
                <div role="alert" class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                    <ul class="list-inside list-disc space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
    @endif

    <main>
        @yield('content')
    </main>

    <footer class="mt-20 border-t border-stone-200 bg-white">
        <div class="mx-auto flex max-w-7xl flex-col gap-3 px-5 py-8 text-sm text-stone-500 sm:flex-row sm:items-center sm:justify-between lg:px-8">
            <span class="font-black tracking-[0.16em] text-stone-900">FORJA.</span>
            <span>Entrena a tu manera. Compra con cabeza.</span>
        </div>
    </footer>
</body>
</html>
