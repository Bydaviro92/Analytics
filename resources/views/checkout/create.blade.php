@extends('layouts.app')

@section('title', 'Finalizar pedido — FORJA')

@section('content')
    <section class="mx-auto max-w-7xl px-5 py-12 lg:px-8">
        <p class="text-xs font-bold uppercase tracking-[0.2em] text-lime-800">Último paso</p>
        <h1 class="mt-2 text-4xl font-black tracking-tight">Datos de envío</h1>

        <div class="mt-8 grid gap-8 lg:grid-cols-[1fr_22rem]">
            <form method="POST" action="{{ route('checkout.store') }}" class="rounded-2xl border border-stone-200 bg-white p-6 sm:p-8">
                @csrf
                <div class="grid gap-5 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label for="shipping_name" class="mb-2 block text-sm font-semibold">Nombre de quien recibe</label>
                        <input id="shipping_name" name="shipping_name" value="{{ old('shipping_name', auth()->user()->name) }}" autocomplete="name" required class="w-full rounded-xl border border-stone-300 px-4 py-3 outline-none focus:border-lime-600">
                    </div>
                    <div class="sm:col-span-2">
                        <label for="shipping_address" class="mb-2 block text-sm font-semibold">Dirección</label>
                        <input id="shipping_address" name="shipping_address" value="{{ old('shipping_address') }}" autocomplete="street-address" required class="w-full rounded-xl border border-stone-300 px-4 py-3 outline-none focus:border-lime-600">
                    </div>
                    <div>
                        <label for="shipping_city" class="mb-2 block text-sm font-semibold">Ciudad</label>
                        <input id="shipping_city" name="shipping_city" value="{{ old('shipping_city') }}" autocomplete="address-level2" required class="w-full rounded-xl border border-stone-300 px-4 py-3 outline-none focus:border-lime-600">
                    </div>
                    <div>
                        <label for="shipping_postal_code" class="mb-2 block text-sm font-semibold">Código postal</label>
                        <input id="shipping_postal_code" name="shipping_postal_code" value="{{ old('shipping_postal_code') }}" autocomplete="postal-code" required class="w-full rounded-xl border border-stone-300 px-4 py-3 outline-none focus:border-lime-600">
                    </div>
                </div>
                <p class="mt-6 rounded-xl bg-stone-100 px-4 py-3 text-sm text-stone-600">Este proyecto registra el pedido y el estado del envío; no procesa pagos reales.</p>
                <button type="submit" class="mt-6 w-full rounded-xl bg-lime-300 px-5 py-3 font-bold text-stone-950 transition hover:bg-lime-200">Confirmar pedido</button>
            </form>

            <aside class="h-fit rounded-2xl bg-stone-950 p-6 text-white">
                <h2 class="text-lg font-bold">Tu pedido</h2>
                <ul class="mt-5 space-y-4">
                    @foreach ($cart->items as $item)
                        <li class="flex justify-between gap-4 text-sm">
                            <span class="text-stone-300">{{ $item->quantity }} × {{ $item->product->name }}</span>
                            <span class="shrink-0 font-semibold">{{ number_format($item->product->price_cents * $item->quantity / 100, 2, ',', '.') }} €</span>
                        </li>
                    @endforeach
                </ul>
                <div class="mt-6 flex justify-between border-t border-stone-700 pt-5 font-bold">
                    <span>Total</span>
                    <span>{{ number_format($subtotalCents / 100, 2, ',', '.') }} €</span>
                </div>
            </aside>
        </div>
    </section>
@endsection
