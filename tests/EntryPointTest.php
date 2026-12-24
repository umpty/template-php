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
        self::assertSame([0, "hello, umpty\n", ''], self::execute(['umpty']));
    }

    public function testRejectsWrongUsage(): void
    {
        [$code, $output, $errors] = self::execute(['--nope']);

        self::assertSame(2, $code);
        self::assertSame('', $output);
        self::assertStringStartsWith('template-php: unexpected argument --nope', $errors);
    }

    public function testStopsQuietlyWhenOutputIsClosed(): void
    {
        self::assertSame([0, '', ''], self::execute([], closed: true));
    }

    /**
     * @param list<string> $arguments
     *
     * @return array{int, string, string}
     */
    private static function execute(array $arguments, bool $closed = false): array
    {
        $errors = tmpfile();
        self::assertIsResource($errors);

        $command = [PHP_BINARY, dirname(__DIR__) . '/bin/template-php', ...$arguments];
        $process = proc_open($command, [1 => ['pipe', 'w'], 2 => $errors], $pipes);
        self::assertIsResource($process);
        self::assertArrayHasKey(1, $pipes);
        $output = $closed ? '' : stream_get_contents($pipes[1]);
        fclose($pipes[1]);
        $code = proc_close($process);
        rewind($errors);

        return [$code, (string) $output, (string) stream_get_contents($errors)];
    }
}
