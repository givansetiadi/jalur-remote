<?php

namespace App\Providers;

use App\Models\Setting;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Blade;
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
        Paginator::defaultView('partials.pagination');

        Blade::directive('icon', fn (string $args) => "<?php echo \\App\\Support\\Icon::svg({$args}); ?>");

        // $site tersedia di semua view: $site['site_name'], $site['lynk_url'], dst.
        View::composer('*', function ($view) {
            $view->with('site', Setting::values());
        });
    }
}
