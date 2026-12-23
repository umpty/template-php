<?php

declare(strict_types=1);

namespace Umpty\TemplatePhp\Tests;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use Umpty\TemplatePhp\Greeter;

#[CoversClass(Greeter::class)]
final class GreeterTest extends TestCase
{
    public function testGreetsByName(): void
    {
        self::assertSame('hello, world', Greeter::greet('world'));
    }
}
