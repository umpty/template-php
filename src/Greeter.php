<?php

declare(strict_types=1);

namespace Umpty\TemplatePhp;

final class Greeter
{
    public static function greet(string $name): string
    {
        return "hello, {$name}";
    }
}
