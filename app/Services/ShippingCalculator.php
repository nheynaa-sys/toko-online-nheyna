<?php

namespace App\Services;

class ShippingCalculator
{
    /**
     * Courier rates per billable kilogram in IDR.
     *
     * @var array<string, array<string, int>>
     */
    private const COURIER_RATES = [
        'JNE' => ['REG' => 15000, 'YES' => 28000, 'Cargo' => 10000],
        'J&T' => ['REG' => 14000, 'YES' => 26000, 'Cargo' => 9500],
        'SiCepat' => ['REG' => 13000, 'YES' => 25000, 'Cargo' => 9000],
    ];

    /**
     * @return array<string, array<string, int>>
     */
    public function rates(): array
    {
        return self::COURIER_RATES;
    }

    /**
     * @return array<int, string>
     */
    public function couriers(): array
    {
        return array_keys(self::COURIER_RATES);
    }

    /**
     * @return array<int, string>
     */
    public function serviceTypes(): array
    {
        return ['REG', 'YES', 'Cargo'];
    }

    public function billableKilograms(int $totalWeightGram): int
    {
        return max(1, (int) ceil($totalWeightGram / 1000));
    }

    public function calculate(string $courier, string $serviceType, int $totalWeightGram): float
    {
        $kg = $this->billableKilograms($totalWeightGram);
        $rate = self::COURIER_RATES[$courier][$serviceType] ?? 15000;

        return (float) ($kg * $rate);
    }
}
