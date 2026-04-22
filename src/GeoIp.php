<?php

namespace Karjah\GeoIp;

use Illuminate\Support\Facades\Http;

class GeoIp {
    protected $status;
    protected $country;
    protected $countryCode;
    protected $region;
    protected $city;

    protected $ip;
    protected $isp;

    protected $message;

    public function __get($key) {
        if(property_exists($this, $key)) {
            return $this->$key;
        }
        return null;
    }

    public function get($ip) {
        $response = Http::get("http://ip-api.com/json/{$ip}")->json();

        if (isset($response['status']) && $response['status'] === 'success') {
            $this->status      = $response['status'];
            $this->country     = $response['country'];
            $this->countryCode = $response['countryCode'];
            $this->region      = $response['regionName'] ?? $response['region'];
            $this->city        = $response['city'];
            $this->ip          = $ip;
            $this->isp         = $response['isp'];
        } else {
            $this->status = $response['status'];
            $this->message   = $response['message'];
        }
        return $this;
    }
}
