<?php

namespace Webkul\Shipping\Carriers;

use Illuminate\Support\Facades\Http;
use Webkul\Checkout\Facades\Cart;
use Webkul\Checkout\Models\CartShippingRate;

class KiriminAja extends AbstractShipping
{
    protected $code = 'kiriminaja';

    protected $apiBase = 'https://tdev.kiriminaja.com/v3';

    public function calculate()
    {
        if (! $this->isAvailable()) {
            return false;
        }

        $apiKey = $this->getConfigData('api_key');

        if (empty($apiKey)) {
            return $this->getFallbackRates();
        }

        return $this->getRatesFromApi($apiKey) ?: $this->getFallbackRates();
    }

    protected function getRatesFromApi(string $apiKey): array
    {
        $cart = Cart::getCart();
        $dest = $cart->shipping_address;

        if (! $dest || ! $dest->city) {
            return [];
        }

        try {
            $response = Http::withHeaders([
                'Accept'        => 'application/json',
                'Api-Key'       => $apiKey,
            ])->post($this->apiBase . '/mitra/rates', [
                'origin_address'      => $this->getConfigData('origin_address'),
                'destination_address' => $dest->address1 . ', ' . $dest->city . ', ' . ($dest->state ?? ''),
                'item_price'          => (int) $cart->base_sub_total,
                'item_weight'         => max(0.1, (float) $cart->items->sum(fn($i) => $i->weight * $i->quantity)),
                'courier'             => $this->getConfigData('couriers') ?: 'jne,jnt,sicepat',
                'origin_lat'          => $this->getConfigData('origin_lat') ?: null,
                'origin_long'         => $this->getConfigData('origin_long') ?: null,
                'destination_lat'     => $dest->latitude ?? null,
                'destination_long'    => $dest->longitude ?? null,
            ]);

            $data = $response->json();

            if (! $response->successful() || empty($data['data'])) {
                return [];
            }

            $rates = [];

            foreach ($data['data'] as $svc) {
                $rate = new CartShippingRate;
                $rate->carrier             = $this->getCode();
                $rate->carrier_title       = strtoupper($svc['courier'] ?? '') . ' via KiriminAja';
                $rate->method              = $this->getCode() . '_' . ($svc['service_code'] ?? $svc['courier'] ?? '');
                $rate->method_title        = ($svc['courier_name'] ?? $svc['courier'] ?? '') . ' ' . ($svc['service_name'] ?? '');
                $rate->method_description  = ($svc['etd'] ?? '?') . ' hari';
                $rate->price               = core()->convertPrice($svc['price'] ?? $svc['cost'] ?? 0);
                $rate->base_price          = $svc['price'] ?? $svc['cost'] ?? 0;
                $rates[] = $rate;
            }

            return $rates;
        } catch (\Exception $e) {
            \Log::warning('KiriminAja API error: ' . $e->getMessage());
            return [];
        }
    }

    protected function getFallbackRates(): array
    {
        $fallback = (int) ($this->getConfigData('fallback_rate') ?: 13000);
        $rate = new CartShippingRate;
        $rate->carrier       = $this->getCode();
        $rate->carrier_title = $this->getConfigData('title') ?: 'KiriminAja';
        $rate->method        = $this->getCode() . '_standard';
        $rate->method_title  = 'Standard Delivery';
        $rate->price         = core()->convertPrice($fallback);
        $rate->base_price    = $fallback;
        return [$rate];
    }
}
