<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
 use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Http;
class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
   

public function boot()
{
    Validator::extend('captcha', function ($attribute, $value, $parameters, $validator) {
        $secret = env('6Le21pYrAAAAABkwiB7beW5cpcYhsdSPChefOvaW');

        $response = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
            'secret' => $secret,
            'response' => $value,
            'remoteip' => request()->ip(),
        ]);

        return $response->json()['success'] ?? false;
    });
}

}
