<?php

namespace App\Services;

use App\Models\Analytic;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class AnalyticsRecorder
{
    /**
     * @param  array<string, mixed>  $properties
     */
    public function record(
        string $key,
        ?Product $product = null,
        ?Order $order = null,
        array $properties = [],
    ): void {
        $request = request();
        $visitorId = $request->hasSession()
            ? $request->session()->get('analytics_visitor_id')
            : null;

        if ($request->hasSession() && ! $visitorId) {
            $visitorId = Str::uuid()->toString();
            $request->session()->put('analytics_visitor_id', $visitorId);
        }

        Analytic::create([
            'key' => $key,
            'user_id' => Auth::id(),
            'product_id' => $product?->id,
            'order_id' => $order?->id,
            'visitor_id' => $visitorId,
            'properties' => $properties,
        ]);
    }
}
