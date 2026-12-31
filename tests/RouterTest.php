<?php

declare(strict_types=1);

use App\Core\Router;
use PHPUnit\Framework\TestCase;

final class RouterTest extends TestCase
{
    public function test404ForUnknownRoute(): void
    {
        $_SERVER['REQUEST_METHOD'] = 'GET';
        $_SERVER['REQUEST_URI'] = '/not-found';
        ob_start();
        (new Router())->dispatch('GET', '/not-found');
        $output = ob_get_clean();
        $this->assertSame(404, http_response_code());
        $this->assertStringContainsString('404', $output);
    }

    public function testQueryStringIsIgnored(): void
    {
        $called = false;
        $router = new Router();
        $router->get('/demo', function () use (&$called): void {
            $called = true;
        });
        ob_start();
        $router->dispatch('GET', '/demo?preview=1');
        ob_end_clean();
        $this->assertTrue($called);
    }
}
