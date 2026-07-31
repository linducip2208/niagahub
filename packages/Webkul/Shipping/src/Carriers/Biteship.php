<?php

namespace Webkul\Shipping\Carriers;

use Illuminate\Support\Facades\Http;
use Webkul\Checkout\Facades\Cart;
use Webkul\Checkout\Models\CartShippingRate;

class Biteship extends AbstractShipping
{
    protected $code = 'biteship';

    protected $apiBase = 'https://api.biteship.com/v1';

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
                'Authorization' => $apiKey,
                'Content-Type'  => 'application/json',
            ])->post($this->apiBase . '/rates/couriers', [
                'origin_area_id'      => $this->getConfigData('origin_area_id'),
                'destination_area_id' => $this->getConfigData('destination_area_id') ?: null,
                'destination_latitude'  => $dest->latitude ?? null,
                'destination_longitude' => $dest->longitude ?? null,
                'destination_postal_code' => $dest->postcode,
                'couriers'            => $this->getConfigData('couriers') ?: 'jne,sicepat,jnt,anteraja',
                'items' => $cart->items->map(fn($item) => [
                    'name'        => $item->name,
                    'description' => substr($item->name, 0, 50),
                    'value'       => (int) $item->base_price,
                    'weight'      => max(100, (int) ($item->weight * 1000)), // grams
                    'quantity'    => $item->quantity,
                ])->toArray(),
            ]);

            $data = $response->json();

            if (! $response->successful() || empty($data['pricing'])) {
                return [];
            }

            $rates = [];

            foreach ($data['pricing'] as $price) {
                $rate = new CartShippingRate;
                $rate->carrier             = $this->getCode();
                $rate->carrier_title       = strtoupper($price['courier_code'] ?? '') . ' via Biteship';
                $rate->method              = $this->getCode() . '_' . ($price['courier_code'] ?? '') . '_' . ($price['courier_service_code'] ?? '');
                $rate->method_title        = ($price['courier_name'] ?? '') . ' ' . ($price['courier_service_name'] ?? '');
                $rate->method_description  = ($price['day'] ?? '?') . ' hari' . ($price['duration'] ? ' (' . $price['duration'] . ')' : '');
                $rate->price               = core()->convertPrice($price['price'] ?? 0);
                $rate->base_price          = $price['price'] ?? 0;
                $rates[] = $rate;
            }

            return $rates;
        } catch (\Exception $e) {
            \Log::warning('Biteship API error: ' . $e->getMessage());
            return [];
        }
    }

    protected function getFallbackRates(): array
    {
        $fallback = (int) ($this->getConfigData('fallback_rate') ?: 15000);
        $rate = new CartShippingRate;
        $rate->carrier       = $this->getCode();
        $rate->carrier_title = $this->getConfigData('title') ?: 'Biteship';
        $rate->method        = $this->getCode() . '_standard';
        $rate->method_title  = 'Standard Delivery';
        $rate->price         = core()->convertPrice($fallback);
        $rate->base_price    = $fallback;
        return [$rate];
    }
}
