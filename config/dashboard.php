<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Dashboard Statistics Cache TTL
    |--------------------------------------------------------------------------
    |
    | Seconds to cache aggregated dashboard statistics. Invalidated automatically
    | when device inventory changes via DashboardCache::bump().
    |
    */

    'cache_ttl' => (int) env('DASHBOARD_CACHE_TTL', 300),

    /*
    |--------------------------------------------------------------------------
    | Lookup Cache TTL
    |--------------------------------------------------------------------------
    |
    | Seconds to cache reference data (device types, statuses) for filters.
    |
    */

    'lookup_cache_ttl' => (int) env('DASHBOARD_LOOKUP_CACHE_TTL', 3600),

];
