@extends('layouts.app')

@section('title', 'Mis pedidos — FORJA')

@section('content')
    <section class="mx-auto max-w-5xl px-5 py-12 lg:px-8">
        <p class="text-xs font-bold uppercase tracking-[0.2em] text-lime-800">Tu historial</p>
        <h1 class="mt-2 text-4xl font-black tracking-tight">Mis pedidos</h1>

        <div class="mt-8 space-y-4">
            @forelse ($orders as $order)
                <a href="{{ route('orders.show', $order) }}" class="flex flex-wrap items-center justify-between gap-4 rounded-2xl border border-stone-200 bg-white p-5 transition hover:border-lime-500">
                    <div>
                        <p class="font-bold">Pedido #{{ $order->id }}</p>
                        <p class="mt-1 text-sm text-stone-500">{{ $order->created_at->format('d/m/Y · H:i') }} · {{ $order->items->sum('quantity') }} artículos</p>
                    </div>
                    <div class="flex items-center gap-4">
                        <span class="rounded-full bg-lime-100 px-3 py-1 text-xs font-bold text-lime-900">{{ \App\Models\Order::STATUSES[$order->status] }}</span>
                        <span class="font-black">{{ number_format($order->total_cents / 100, 2, ',', '.') }} €</span>
                    </div>
                </a>
            @empty
                <div class="rounded-3xl border border-dashed border-stone-300 bg-white px-6 py-16 text-center">
                    <p class="text-lg font-bold">Aún no tienes pedidos.</p>
                    <a href="{{ route('catalog.index') }}" class="mt-5 inline-flex rounded-xl bg-lime-300 px-5 py-3 text-sm font-bold text-stone-950">Explorar la tienda</a>
                </div>
            @endforelse
        </div>

        <div class="mt-8">{{ $orders->links() }}</div>
    </section>
@endsection
