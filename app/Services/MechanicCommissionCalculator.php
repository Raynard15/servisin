<?php

namespace App\Services;

class MechanicCommissionCalculator
{
    /** Return commission in cents, rounded to the nearest cent. */
    public function calculateCents(int $serviceTotalCents, string|float $ratePercent): int
    {
        $rateBasisPoints = (int) round((float) $ratePercent * 100);

        return intdiv(($serviceTotalCents * $rateBasisPoints) + 5_000, 10_000);
    }
}
