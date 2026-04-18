<?php
namespace App\Providers;

use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\File;
use Illuminate\Support\ServiceProvider;
use Kreait\Firebase\Factory;
use Kreait\Firebase\Messaging;

class FirebaseServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->app->singleton(Messaging::class, function ($app) {
            $path = base_path(config('firebase.credentials.file'));

            if (! File::exists($path) || App::runningInConsole()) {
                return null;
            }

            return (new Factory)
                ->withServiceAccount($path)
                ->createMessaging();
        });
    }

    public function boot()
    {
        //
    }
}
