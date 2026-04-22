<?php

namespace Karjah\GeoIP\Facades;

use Illuminate\Support\Facades\Facade;

class GeoIp extends Facade {

    protected static function getFacadeAccessor() {
        return 'geo-ip';
    }
}
