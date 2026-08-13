<?php

declare(strict_types=1);

use Crmleaf\Payroll\Tools\EsiCalculator\Http\Controllers\EsiCalculatorController;
use Illuminate\Support\Facades\Route;

/*
 * Loaded by EsiCalculatorServiceProvider only when config('esi-calculator.route.enabled')
 * is true, so requiring the package never adds a URL on its own.
 */

/** @var \Illuminate\Contracts\Config\Repository $config */
$config = app('config');

Route::middleware((array) $config->get('esi-calculator.route.middleware', ['web']))
    ->prefix((string) $config->get('esi-calculator.route.prefix', 'tools'))
    ->group(static function () use ($config): void {
        Route::match(['get', 'post'], '/esi-calculator', EsiCalculatorController::class)
            ->name((string) $config->get('esi-calculator.route.name', 'esi-calculator'));
    });
