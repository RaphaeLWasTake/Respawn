<?php

namespace Tests\Feature;

use App\Providers\AppServiceProvider;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class ProductionUrlSchemeTest extends TestCase
{
    public function test_production_checkout_url_uses_https(): void
    {
        $previousEnvironment = $this->app['env'];
        $this->app['env'] = 'production';

        try {
            (new AppServiceProvider($this->app))->boot();

            $this->assertSame(
                'https://localhost/games/genshin-impact/orders',
                route('orders.store', 'genshin-impact')
            );
        } finally {
            URL::forceScheme(null);
            $this->app['env'] = $previousEnvironment;
        }
    }
}
