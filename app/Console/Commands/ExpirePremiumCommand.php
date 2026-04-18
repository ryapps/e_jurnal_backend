<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Profile;
use Carbon\Carbon;

class ExpirePremiumCommand extends Command
{
    protected $signature = 'premium:expire';
    protected $description = 'Disable premium users whose subscription has expired';

    // detect user if premium subcription is ended
    public function handle()
    {
        $expiredProfiles = Profile::where('is_premium', 1)
            ->whereNotNull('premium_expired_at')
            ->where('premium_expired_at', '<', Carbon::today())
            ->get();

        foreach ($expiredProfiles as $profile) {
            $profile->update([
                'is_premium'         => false,
                'is_premium_private' => false,
            ]);

            // optional: lock classrooms again
            $profile->classrooms()
                ->where('is_locked', 0)
                ->update(['is_locked' => 1]);
        }

        $this->info("Expired {$expiredProfiles->count()} premium users.");
    }
}
