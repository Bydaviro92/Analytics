@extends('layouts.app')

@section('title', 'Crear cuenta — FORJA')

@section('content')
    <section class="mx-auto max-w-xl px-5 py-16">
        <div class="rounded-3xl border border-stone-200 bg-white p-7 shadow-sm sm:p-10">
            <p class="text-xs font-bold uppercase tracking-[0.2em] text-lime-800">Empieza aquí</p>
            <h1 class="mt-3 text-3xl font-black">Crea tu cuenta</h1>
            <form method="POST" action="{{ route('register.store') }}" class="mt-8 space-y-5">
                @csrf
                <div>
                    <label for="name" class="mb-2 block text-sm font-semibold">Nombre</label>
                    <input id="name" name="name" value="{{ old('name') }}" autocomplete="name" required class="w-full rounded-xl border border-stone-300 px-4 py-3 outline-none focus:border-lime-600">
                </div>
                <div>
                    <label for="email" class="mb-2 block text-sm font-semibold">Correo electrónico</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required class="w-full rounded-xl border border-stone-300 px-4 py-3 outline-none focus:border-lime-600">
                </div>
                <div>
                    <label for="password" class="mb-2 block text-sm font-semibold">Contraseña</label>
                    <input id="password" name="password" type="password" autocomplete="new-password" required class="w-full rounded-xl border border-stone-300 px-4 py-3 outline-none focus:border-lime-600">
                </div>
                <div>
                    <label for="password_confirmation" class="mb-2 block text-sm font-semibold">Repite la contraseña</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required class="w-full rounded-xl border border-stone-300 px-4 py-3 outline-none focus:border-lime-600">
                </div>
                <button type="submit" class="w-full rounded-xl bg-lime-300 px-5 py-3 font-bold text-stone-950 transition hover:bg-lime-200">Crear cuenta</button>
            </form>
            <p class="mt-6 text-center text-sm text-stone-500">¿Ya tienes una cuenta? <a href="{{ route('login') }}" class="font-bold text-stone-950 underline underline-offset-4">Entrar</a></p>
        </div>
    </section>
@endsection
