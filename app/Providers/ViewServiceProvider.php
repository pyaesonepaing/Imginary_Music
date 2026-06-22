<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Category;

class ViewServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        View::composer('layouts.store', function ($view) {
            $rootCategories = Category::whereNull('parent_id')
                ->with('children')
                ->orderBy('name')
                ->get();

            $view->with('rootCategories', $rootCategories);
        });
    }
}
