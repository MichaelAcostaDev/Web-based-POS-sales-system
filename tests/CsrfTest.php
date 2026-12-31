<?php

declare(strict_types=1);

use App\Support\Csrf;
use PHPUnit\Framework\TestCase;

final class CsrfTest extends TestCase
{
    protected function setUp(): void
    {
        $_SESSION = [];
        $_POST = [];
    }

    public function testTokenValidates(): void
    {
        $token = Csrf::token();
        $_POST['_csrf'] = $token;
        $this->assertTrue(Csrf::validate());
    }

    public function testMismatchRejected(): void
    {
        Csrf::token();
        $_POST['_csrf'] = str_repeat('0', 64);
        $this->assertFalse(Csrf::validate());
    }
}
