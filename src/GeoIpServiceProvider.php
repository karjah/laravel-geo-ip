<?php

namespace Karjah\GeoIp;

use Illuminate\Support\ServiceProvider;

class GeoIpServiceProvider extends ServiceProvider {
    public function register() {
        $this->app->bind('geo-ip', function ($app) {
            return new \Karjah\GeoIp\GeoIp();
        });

    }

    public function boot() {
        $this->app->booting(function () {
            $loader = \Illuminate\Foundation\AliasLoader::getInstance();
            $loader->alias('GeoIp', \Karjah\GeoIp\Facades\GeoIp::class);
        });
    }
}
