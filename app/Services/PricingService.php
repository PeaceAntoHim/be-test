<?php

namespace App\Services;

class PricingService
{
    public function calculate(string $type, int $qty, string $day)
    {
        $price = 0;
        $discount = 0;

        if ($type === 'A') {
            $price = 99900;

            if ($qty > 50) {
                $discount += 0.05;
            }

            if (in_array($day, ['Monday', 'Thursday'])) {
                $discount += 0.10;
            }
        }
        
        if ($type === 'B') {
            $price = 49900;

            if ($qty > 100) {
                $discount += 0.10;
            }

            if ($day === 'Friday') {
                $discount += 0.05;
            }
        }

        $total = $price * $qty;
        $final = $discount > 0 
        ? $total - ($total * $discount) 
        : $total;

        return [
            'total' => $total,
            'discount' => $discount,
            'final' => $final
        ];
    }
}