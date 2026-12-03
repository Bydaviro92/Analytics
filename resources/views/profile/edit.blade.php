@extends('layouts.app')

@section('title', 'Mi cuenta — FORJA')

@section('content')
    <section class="mx-auto grid max-w-5xl gap-8 px-5 py-12 lg:grid-cols-[1fr_19rem] lg:px-8">
        <div>
            <p class="text-xs font-bold uppercase tracking-[0.2em] text-lime-800">Tu perfil</p>
            <h1 class="mt-2 text-4xl font-black tracking-tight">Mi cuenta</h1>

            <form method="POST" action="{{ route('profile.update') }}" class="mt-8 space-y-5 rounded-2xl border border-stone-200 bg-white p-6 sm:p-8">
                @csrf
                @method('PUT')
                <div>
                    <label for="name" class="mb-2 block text-sm font-semibold">Nombre</label>
                    <input id="name" name="name" value="{{ old('name', $user->name) }}" required class="w-full rounded-xl border border-stone-300 px-4 py-3 outline-none focus:border-lime-600">
                </div>
                <div>
                    <label for="email" class="mb-2 block text-sm font-semibold">Correo electrónico</label>
                    <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required class="w-full rounded-xl border border-stone-300 px-4 py-3 outline-none focus:border-lime-600">
                </div>
                <div class="border-t border-stone-200 pt-5">
                    <h2 class="font-bold">Cambiar contraseña <span class="font-normal text-stone-500">(opcional)</span></h2>
                    <div class="mt-4 grid gap-4 sm:grid-cols-2">
                        <div class="sm:col-span-2">
                            <label for="current_password" class="mb-2 block text-sm font-semibold">Contraseña actual</label>
                            <input id="current_password" name="current_password" type="password" autocomplete="current-password" class="w-full rounded-xl border border-stone-300 px-4 py-3 outline-none focus:border-lime-600">
                        </div>
                        <div>
                            <label for="password" class="mb-2 block text-sm font-semibold">Nueva contraseña</label>
                            <input id="password" name="password" type="password" autocomplete="new-password" class="w-full rounded-xl border border-stone-300 px-4 py-3 outline-none focus:border-lime-600">
                        </div>
                        <div>
                            <label for="password_confirmation" class="mb-2 block text-sm font-semibold">Repite la contraseña nueva</label>
                            <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" class="w-full rounded-xl border border-stone-300 px-4 py-3 outline-none focus:border-lime-600">
                        </div>
                    </div>
                </div>
                <button type="submit" class="rounded-xl bg-stone-950 px-6 py-3 font-bold text-white transition hover:bg-lime-300 hover:text-stone-950">Guardar cambios</button>
            </form>
        </div>

        <aside class="h-fit rounded-2xl border border-red-200 bg-red-50 p-6">
            <h2 class="font-bold text-red-900">Eliminar cuenta</h2>
            <p class="mt-2 text-sm leading-6 text-red-800">Esta acción elimina tu perfil y tu carrito. Los pedidos y las analíticas se conservan sin asociarlos a tu cuenta.</p>
            <form method="POST" action="{{ route('profile.destroy') }}" class="mt-5 space-y-3">
                @csrf
                @method('DELETE')
                <label for="delete-password" class="block text-sm font-semibold text-red-900">Confirma tu contraseña</label>
                <input id="delete-password" name="password" type="password" autocomplete="current-password" required class="w-full rounded-xl border border-red-200 bg-white px-4 py-3 outline-none focus:border-red-500">
                <button type="submit" class="w-full rounded-xl bg-red-700 px-4 py-3 text-sm font-bold text-white transition hover:bg-red-800">Eliminar cuenta</button>
            </form>
        </aside>
    </section>
@endsection
