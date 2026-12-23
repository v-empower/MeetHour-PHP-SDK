<?php

namespace MeetHourApp\Services;

use Illuminate\Support\ServiceProvider;
use MeetHourApp\Client\MeetHourClient;

/**
 * Laravel service provider (auto-discovered). Binds MeetHourClient, configured from config('services.meethour')
 * when present:
 *
 *     // config/services.php
 *     'meethour' => [
 *         'client_id' => env('MEETHOUR_CLIENT_ID'),
 *         'client_secret' => env('MEETHOUR_CLIENT_SECRET'),
 *         'base_url' => env('MEETHOUR_BASE_URL', 'https://api.meethour.io'),
 *     ],
 */
class MHApiServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->app->singleton(MeetHourClient::class, function ($app) {
            $config = $app->bound('config') ? (array) $app['config']->get('services.meethour', []) : [];

            return new MeetHourClient(array_filter($config, static function ($value) {
                return $value !== null && $value !== '';
            }));
        });

        $this->app->singleton(MHApiService::class, function ($app) {
            $config = $app->bound('config') ? (array) $app['config']->get('services.meethour', []) : [];

            return new MHApiService(isset($config['base_url']) ? $config['base_url'] : 'https://api.meethour.io');
        });
    }
}
