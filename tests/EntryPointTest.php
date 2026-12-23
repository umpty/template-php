<?php

declare(strict_types=1);

namespace Umpty\TemplatePhp\Tests;

use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\TestCase;

#[CoversNothing]
final class EntryPointTest extends TestCase
{
    public function testPrintsGreeting(): void
    {
        $command = [PHP_BINARY, dirname(__DIR__) . '/bin/template-php'];
        $process = proc_open($command, [1 => ['pipe', 'w']], $pipes);
        self::assertIsResource($process);
        self::assertArrayHasKey(1, $pipes);

        $output = stream_get_contents($pipes[1]);
        fclose($pipes[1]);

        self::assertSame(0, proc_close($process));
        self::assertSame("hello, world\n", $output);
    }
}
