<?php

namespace App\Providers;

use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        App::setLocale(config('app.locale', 'ru'));

        if (! $this->app->runningInConsole()) {
            $this->app->booted(function (): void {
                $request = request();
                if ($request && $request->getHttpHost()) {
                    URL::forceRootUrl($request->getSchemeAndHttpHost());
                }
            });
        }

        View::composer('layouts.app', function ($view): void {
            $cart = session('cart', []);
            $cartItemCount = is_array($cart) ? count($cart) : 0;
            $view->with('cartItemCount', $cartItemCount);
        });
    }
}
