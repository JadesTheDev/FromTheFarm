<?php
declare(strict_types=1);
namespace FromTheFarm\Support;

final class Money
{
    public static function cents(string $price): int
    {
        $parts = explode('.', $price);
        return (int)$parts[0] * 100 + (int)str_pad($parts[1] ?? '', 2, '0');
    }

    public static function totals(array $products, array $quantities): array
    {
        $subtotal = 0;
        foreach ($products as $product) {
            $subtotal += $product['unitPriceCents'] * ($quantities[$product['id']] ?? 0);
        }
        $tax = (int)round($subtotal * 0.05, 0, PHP_ROUND_HALF_UP);
        $shipping = (int)round($subtotal * 0.10, 0, PHP_ROUND_HALF_UP);
        return ['subtotal' => $subtotal, 'tax' => $tax, 'shipping' => $shipping,
            'total' => $subtotal + $tax + $shipping];
    }
}
