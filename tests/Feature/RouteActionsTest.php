<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class RouteActionsTest extends TestCase
{
    // Route aktif tanpa metode controller = 500 saat diklik (dulu: cetak/rapor-semester, setting/*).
    public function test_every_route_action_resolves_to_an_existing_method(): void
    {
        $missing = [];

        foreach (Route::getRoutes() as $route) {
            $action = $route->getActionName();

            if (!str_contains($action, '@')) {
                continue;
            }

            [$class, $method] = explode('@', $action, 2);

            if (!class_exists($class) || !method_exists($class, $method)) {
                $missing[] = $route->uri().' -> '.$action;
            }
        }

        $this->assertSame([], $missing);
    }
}
