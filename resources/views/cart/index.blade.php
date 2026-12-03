@extends('layouts.app')

@section('title', 'Tu carrito — FORJA')

@section('content')
    <section class="mx-auto max-w-7xl px-5 py-12 lg:px-8">
        <p class="text-xs font-bold uppercase tracking-[0.2em] text-lime-800">Casi lo tienes</p>
        <h1 class="mt-2 text-4xl font-black tracking-tight">Tu carrito</h1>

        @if (! $cart || $cart->items->isEmpty())
            <div class="mt-8 rounded-3xl border border-dashed border-stone-300 bg-white px-6 py-16 text-center">
                <p class="text-lg font-bold">Todavía no has añadido nada.</p>
                <a href="{{ route('catalog.index') }}" class="mt-5 inline-flex rounded-xl bg-lime-300 px-5 py-3 text-sm font-bold text-stone-950 transition hover:bg-lime-200">Explorar la tienda</a>
            </div>
        @else
            <div class="mt-8 grid gap-8 lg:grid-cols-[1fr_21rem]">
                <div class="space-y-4">
                    @foreach ($cart->items as $item)
                        <article class="grid gap-5 rounded-2xl border border-stone-200 bg-white p-5 sm:grid-cols-[1fr_auto] sm:items-center">
                            <div>
                                <a href="{{ route('products.show', $item->product) }}" class="text-lg font-bold transition hover:text-lime-800">{{ $item->product->name }}</a>
                                <p class="mt-1 text-sm text-stone-500">{{ number_format($item->product->price_cents / 100, 2, ',', '.') }} € / unidad</p>
                            </div>
                            <div class="flex flex-wrap items-center gap-3">
                                <form method="POST" action="{{ route('cart.items.update', $item) }}" class="flex items-center gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <label for="quantity-{{ $item->id }}" class="sr-only">Cantidad de {{ $item->product->name }}</label>
                                    <input id="quantity-{{ $item->id }}" name="quantity" type="number" min="1" max="{{ min($item->product->stock, 99) }}" value="{{ $item->quantity }}" class="w-20 rounded-lg border border-stone-300 px-3 py-2 text-center text-sm">
                                    <button type="submit" class="rounded-lg border border-stone-300 px-3 py-2 text-xs font-bold transition hover:border-stone-950">Actualizar</button>
                                </form>
                                <span class="min-w-24 text-right font-black">{{ number_format($item->product->price_cents * $item->quantity / 100, 2, ',', '.') }} €</span>
                                <form method="POST" action="{{ route('cart.items.destroy', $item) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-semibold text-red-700 underline underline-offset-4">Quitar</button>
                                </form>
                            </div>
                        </article>
                    @endforeach
                </div>

                <aside class="h-fit rounded-2xl bg-stone-950 p-6 text-white">
                    <h2 class="text-lg font-bold">Resumen</h2>
                    <div class="mt-5 flex justify-between border-t border-stone-700 pt-5 text-sm text-stone-300">
                        <span>Subtotal</span>
                        <span>{{ number_format($subtotalCents / 100, 2, ',', '.') }} €</span>
                    </div>
                    <p class="mt-3 text-xs leading-5 text-stone-400">El envío se gestiona según la dirección de entrega durante el pedido.</p>
                    <a href="{{ route('checkout.show') }}" class="mt-6 block rounded-xl bg-lime-300 px-5 py-3 text-center font-bold text-stone-950 transition hover:bg-lime-200">Continuar al pedido</a>
                </aside>
            </div>
        @endif
    </section>
@endsection
