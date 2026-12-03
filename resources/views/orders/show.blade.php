@extends('layouts.app')

@section('title', 'Pedido #'.$order->id.' — FORJA')

@section('content')
    <section class="mx-auto max-w-5xl px-5 py-12 lg:px-8">
        <a href="{{ route('orders.index') }}" class="text-sm font-semibold text-stone-500 transition hover:text-stone-950">← Volver a mis pedidos</a>

        <div class="mt-6 flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-lime-800">Detalle del pedido</p>
                <h1 class="mt-2 text-4xl font-black tracking-tight">Pedido #{{ $order->id }}</h1>
            </div>
            <span class="rounded-full bg-lime-100 px-4 py-2 text-sm font-bold text-lime-900">{{ \App\Models\Order::STATUSES[$order->status] }}</span>
        </div>

        <div class="mt-8 grid gap-8 lg:grid-cols-[1fr_18rem]">
            <div class="space-y-3">
                @foreach ($order->items as $item)
                    <article class="flex items-start justify-between gap-5 rounded-2xl border border-stone-200 bg-white p-5">
                        <div>
                            <h2 class="font-bold">{{ $item->product_name }}</h2>
                            <p class="mt-1 text-sm text-stone-500">{{ $item->quantity }} × {{ number_format($item->unit_price_cents / 100, 2, ',', '.') }} €</p>
                        </div>
                        <span class="font-black">{{ number_format($item->quantity * $item->unit_price_cents / 100, 2, ',', '.') }} €</span>
                    </article>
                @endforeach
            </div>

            <aside class="h-fit rounded-2xl bg-stone-950 p-6 text-white">
                <h2 class="font-bold">Entrega</h2>
                <p class="mt-4 text-sm leading-6 text-stone-300">{{ $order->shipping_name }}<br>{{ $order->shipping_address }}<br>{{ $order->shipping_postal_code }} {{ $order->shipping_city }}</p>
                <div class="mt-6 flex justify-between border-t border-stone-700 pt-5 font-bold">
                    <span>Total</span>
                    <span>{{ number_format($order->total_cents / 100, 2, ',', '.') }} €</span>
                </div>
                <p class="mt-5 text-xs leading-5 text-stone-400">Estado actualizado: {{ $order->updated_at->format('d/m/Y · H:i') }}</p>
            </aside>
        </div>
    </section>
@endsection
