@extends('layouts.app')

@section('title', 'Tienda de entrenamiento — FORJA')

@section('content')
    <section class="bg-stone-950 text-white">
        <div class="mx-auto grid max-w-7xl gap-10 px-5 py-16 sm:py-20 lg:grid-cols-[1.25fr_0.75fr] lg:items-end lg:px-8">
            <div>
                <p class="mb-4 text-xs font-bold uppercase tracking-[0.24em] text-lime-300">Tu rutina. Tu terreno.</p>
                <h1 class="max-w-3xl text-4xl font-black leading-tight tracking-tight sm:text-6xl">Entrena fuerte.<br><span class="text-lime-300">Equípate mejor.</span></h1>
                <p class="mt-6 max-w-xl text-base leading-7 text-stone-300">Ropa técnica, nutrición deportiva y material de entrenamiento, listos para acompañarte en cada repetición.</p>
            </div>
            <form method="GET" action="{{ route('catalog.index') }}" class="flex gap-2 rounded-2xl bg-white p-2">
                <label for="hero-search" class="sr-only">Buscar productos</label>
                <input id="hero-search" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="¿Qué necesitas para entrenar?" class="min-w-0 flex-1 rounded-xl px-4 py-3 text-sm text-stone-950 outline-none placeholder:text-stone-400 focus:ring-2 focus:ring-lime-400">
                <button class="rounded-xl bg-lime-300 px-5 py-3 text-sm font-bold text-stone-950 transition hover:bg-lime-200" type="submit">Buscar</button>
            </form>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-5 py-12 lg:px-8">
        <div class="mb-8 flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-lime-700">Selección FORJA</p>
                <h2 class="mt-2 text-3xl font-black tracking-tight">Encuentra tu equipo</h2>
            </div>
            <p class="text-sm text-stone-500">{{ $products->total() }} productos</p>
        </div>

        <form method="GET" action="{{ route('catalog.index') }}" class="mb-8 grid gap-3 rounded-2xl border border-stone-200 bg-white p-4 sm:grid-cols-2 lg:grid-cols-6">
            <label class="sr-only" for="catalog-search">Buscar</label>
            <input id="catalog-search" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Buscar productos..." class="rounded-xl border border-stone-200 px-4 py-3 text-sm outline-none focus:border-lime-500 sm:col-span-2 lg:col-span-2">

            <label class="sr-only" for="catalog-category">Categoría</label>
            <select id="catalog-category" name="category" class="rounded-xl border border-stone-200 bg-white px-4 py-3 text-sm outline-none focus:border-lime-500">
                <option value="">Todas las categorías</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->slug }}" @selected(($filters['category'] ?? '') === $category->slug)>{{ $category->name }}</option>
                @endforeach
            </select>

            <label class="sr-only" for="minimum-price">Precio mínimo</label>
            <input id="minimum-price" name="min_price" type="number" min="0" step="0.01" value="{{ $filters['min_price'] ?? '' }}" placeholder="Mínimo €" class="rounded-xl border border-stone-200 px-4 py-3 text-sm outline-none focus:border-lime-500">

            <label class="sr-only" for="maximum-price">Precio máximo</label>
            <input id="maximum-price" name="max_price" type="number" min="0" step="0.01" value="{{ $filters['max_price'] ?? '' }}" placeholder="Máximo €" class="rounded-xl border border-stone-200 px-4 py-3 text-sm outline-none focus:border-lime-500">

            <label class="sr-only" for="catalog-sort">Ordenar</label>
            <select id="catalog-sort" name="sort" class="rounded-xl border border-stone-200 bg-white px-4 py-3 text-sm outline-none focus:border-lime-500">
                <option value="newest" @selected(($filters['sort'] ?? 'newest') === 'newest')>Más recientes</option>
                <option value="price_asc" @selected(($filters['sort'] ?? '') === 'price_asc')>Menor precio</option>
                <option value="price_desc" @selected(($filters['sort'] ?? '') === 'price_desc')>Mayor precio</option>
            </select>

            <button type="submit" class="rounded-xl bg-stone-950 px-5 py-3 text-sm font-bold text-white transition hover:bg-stone-800 sm:col-span-2 lg:col-span-6">Aplicar filtros</button>
        </form>

        @if ($products->isNotEmpty())
            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                @foreach ($products as $product)
                    <article class="group overflow-hidden rounded-2xl border border-stone-200 bg-white transition hover:-translate-y-1 hover:border-stone-300 hover:shadow-xl">
                        <a href="{{ route('products.show', $product) }}" class="block">
                            <div class="relative flex aspect-[4/3] items-center justify-center overflow-hidden bg-stone-100">
                                @if ($product->image_url)
                                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                                @else
                                    <div class="absolute inset-0 bg-[radial-gradient(circle_at_25%_30%,#d9f99d_0,transparent_35%),linear-gradient(135deg,#e7e5e4,#fafaf9)]"></div>
                                    <span class="relative max-w-[75%] text-center text-xs font-black uppercase tracking-[0.2em] text-stone-500">{{ $product->category?->name ?? 'FORJA' }}</span>
                                @endif
                                <span class="absolute left-4 top-4 rounded-full bg-white/90 px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-stone-700">{{ $product->category?->name ?? 'Entrenamiento' }}</span>
                            </div>
                            <div class="p-5">
                                <h3 class="font-bold leading-6 group-hover:text-lime-800">{{ $product->name }}</h3>
                                <p class="mt-2 line-clamp-2 min-h-10 text-sm leading-5 text-stone-500">{{ $product->description }}</p>
                                <div class="mt-5 flex items-center justify-between">
                                    <span class="text-lg font-black">{{ number_format($product->price_cents / 100, 2, ',', '.') }} €</span>
                                    @if ($product->stock > 0)
                                        <span class="text-xs font-semibold text-lime-800">Disponible</span>
                                    @else
                                        <span class="text-xs font-semibold text-stone-400">Agotado</span>
                                    @endif
                                </div>
                            </div>
                        </a>
                        @if ($product->stock > 0)
                            @auth
                                <form method="POST" action="{{ route('cart.items.store', $product) }}" class="px-5 pb-5">
                                    @csrf
                                    <input type="hidden" name="quantity" value="1">
                                    <button type="submit" class="w-full rounded-xl bg-lime-300 px-4 py-3 text-sm font-bold text-stone-950 transition hover:bg-lime-200">Añadir al carrito</button>
                                </form>
                            @else
                                <div class="px-5 pb-5">
                                    <a href="{{ route('login') }}" class="block rounded-xl border border-stone-200 px-4 py-3 text-center text-sm font-bold transition hover:border-stone-400">Entra para comprar</a>
                                </div>
                            @endauth
                        @endif
                    </article>
                @endforeach
            </div>
            <div class="mt-10">{{ $products->links() }}</div>
        @else
            <div class="rounded-3xl border border-dashed border-stone-300 bg-white px-6 py-16 text-center">
                <p class="text-lg font-bold">No encontramos productos con esos filtros.</p>
                <a href="{{ route('catalog.index') }}" class="mt-4 inline-block text-sm font-bold text-lime-800 underline underline-offset-4">Ver todo el catálogo</a>
            </div>
        @endif
    </section>
@endsection
