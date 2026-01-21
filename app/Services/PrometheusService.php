<?php

namespace App\Services;

use Prometheus\CollectorRegistry;
use Prometheus\Storage\InMemory;

class PrometheusService
{
    private static $registry;

    public static function getRegistry(): CollectorRegistry
    {
        if (!self::$registry) {
            self::$registry = new CollectorRegistry(new InMemory());
        }

        return self::$registry;
    }
}
