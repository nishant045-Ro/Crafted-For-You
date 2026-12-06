<?php

namespace App\Providers;

use App\Listeners\MergeGuestCart;
use App\Models\Cart;
use App\Models\Category;
use Illuminate\Auth\Events\Login;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Event::listen(Login::class, MergeGuestCart::class);

        View::composer('components.shop.*', function ($view) {
            $view->with('navCategories', Category::active()->orderBy('sort_order')->orderBy('name')->get());
        });

        View::composer('layouts.app', function ($view) {
            $view->with('globalCartCount', $this->cartCount());
        });
    }

    private function cartCount(): int
    {
        if (! request()->hasSession()) {
            return 0;
        }

        return (int) Cart::current()->items()->sum('quantity');
    }
}
