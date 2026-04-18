<?php
namespace App\Helpers;

use Carbon\Carbon;

class PremiumHelper
{
    // checking user active premium subcription where not expired
    public static function isActive($profile): bool
    {
        if (!$profile?->is_premium) return false;

        if ($profile->premium_expired_at &&
            Carbon::parse($profile->premium_expired_at)->isPast()) {
            return false;
        }

        return true;
    }
}
