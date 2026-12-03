@extends('layouts.app')

@section('title', 'Entrar — FORJA')

@section('content')
    <section class="mx-auto max-w-xl px-5 py-16">
        <div class="rounded-3xl border border-stone-200 bg-white p-7 shadow-sm sm:p-10">
            <p class="text-xs font-bold uppercase tracking-[0.2em] text-lime-800">Qué bueno verte</p>
            <h1 class="mt-3 text-3xl font-black">Entra en tu cuenta</h1>
            <form method="POST" action="{{ route('login.store') }}" class="mt-8 space-y-5">
                @csrf
                <div>
                    <label for="email" class="mb-2 block text-sm font-semibold">Correo electrónico</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required autofocus class="w-full rounded-xl border border-stone-300 px-4 py-3 outline-none focus:border-lime-600">
                </div>
                <div>
                    <label for="password" class="mb-2 block text-sm font-semibold">Contraseña</label>
                    <input id="password" name="password" type="password" autocomplete="current-password" required class="w-full rounded-xl border border-stone-300 px-4 py-3 outline-none focus:border-lime-600">
                </div>
                <label class="flex items-center gap-3 text-sm text-stone-600">
                    <input type="checkbox" name="remember" value="1" class="size-4 rounded border-stone-300 accent-lime-500">
                    Mantener la sesión iniciada
                </label>
                <button type="submit" class="w-full rounded-xl bg-stone-950 px-5 py-3 font-bold text-white transition hover:bg-lime-300 hover:text-stone-950">Entrar</button>
            </form>
            <p class="mt-6 text-center text-sm text-stone-500">¿Aún no tienes cuenta? <a href="{{ route('register') }}" class="font-bold text-stone-950 underline underline-offset-4">Regístrate</a></p>
        </div>
    </section>
@endsection
