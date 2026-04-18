<?php

namespace App\Helpers;

use App\Models\PremiumPackage;
use Carbon\Carbon;

class SubscriptionHelper
{
    // calcuation expired date
    public static function calculateExpired(
        Carbon $start,
        PremiumPackage $package
    ): Carbon {
        if ($package->duration_value <= 0) {
            throw new \Exception('Duration value must be greater than 0');
        }
    }
}
