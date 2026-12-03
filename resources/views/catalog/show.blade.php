@extends('layouts.app')

@section('title', $product->name.' — FORJA')

@section('content')
    <section class="mx-auto max-w-7xl px-5 py-12 lg:px-8">
        <a href="{{ route('catalog.index') }}" class="text-sm font-semibold text-stone-500 transition hover:text-stone-950">← Volver a la tienda</a>

        <div class="mt-8 grid gap-10 lg:grid-cols-2 lg:gap-16">
            <div class="relative flex min-h-80 items-center justify-center overflow-hidden rounded-3xl bg-stone-100 sm:min-h-[30rem]">
                @if ($product->image_url)
                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="absolute inset-0 h-full w-full object-cover">
                @else
                    <div class="absolute inset-0 bg-[radial-gradient(circle_at_20%_25%,#d9f99d_0,transparent_35%),linear-gradient(135deg,#e7e5e4,#fafaf9)]"></div>
                    <span class="relative text-center text-sm font-black uppercase tracking-[0.25em] text-stone-500">{{ $product->category?->name ?? 'FORJA' }}</span>
                @endif
            </div>

            <div class="flex flex-col justify-center">
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-lime-800">{{ $product->category?->name ?? 'Entrenamiento' }}</p>
                <h1 class="mt-3 text-4xl font-black leading-tight tracking-tight sm:text-5xl">{{ $product->name }}</h1>
                <p class="mt-5 text-3xl font-black">{{ number_format($product->price_cents / 100, 2, ',', '.') }} €</p>
                <p class="mt-6 leading-7 text-stone-600">{{ $product->description }}</p>
                <p class="mt-6 text-sm font-semibold {{ $product->stock > 0 ? 'text-lime-800' : 'text-stone-400' }}">
                    {{ $product->stock > 0 ? 'En stock · '.$product->stock.' unidades disponibles' : 'Agotado temporalmente' }}
                </p>

                @if ($product->stock > 0)
                    @auth
                        <form method="POST" action="{{ route('cart.items.store', $product) }}" class="mt-8 flex flex-wrap gap-3">
                            @csrf
                            <label for="quantity" class="sr-only">Cantidad</label>
                            <input id="quantity" name="quantity" type="number" min="1" max="{{ min($product->stock, 99) }}" value="1" class="w-24 rounded-xl border border-stone-300 px-4 py-3 text-center font-semibold outline-none focus:border-lime-600">
                            <button type="submit" class="flex-1 rounded-xl bg-stone-950 px-6 py-3 font-bold text-white transition hover:bg-lime-300 hover:text-stone-950">Añadir al carrito</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="mt-8 inline-flex justify-center rounded-xl bg-stone-950 px-6 py-3 font-bold text-white transition hover:bg-lime-300 hover:text-stone-950">Entra para comprar</a>
                    @endauth
                @endif
            </div>
        </div>
    </section>
@endsection
