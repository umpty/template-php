<?php

declare(strict_types=1);

namespace Umpty\TemplatePhp\Tests;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;
use SplFileObject;
use SplTempFileObject;
use Umpty\TemplatePhp\Cli;
use Umpty\TemplatePhp\Greeter;

#[CoversClass(Cli::class)]
#[UsesClass(Greeter::class)]
final class CliTest extends TestCase
{
    /**
     * @param list<string> $arguments
     */
    #[DataProvider('invocations')]
    public function testReportsResult(array $arguments, int $code, string $output, string $errors): void
    {
        $stdout = new SplTempFileObject();
        $stderr = new SplTempFileObject();

        self::assertSame($code, Cli::run(['template-php', ...$arguments], $stdout, $stderr));
        self::assertStringMatchesFormat($output, self::written($stdout));
        self::assertStringMatchesFormat($errors, self::written($stderr));
    }

    /**
     * @return array<non-decimal-int-string, array{list<string>, int, string, string}>
     */
    public static function invocations(): array
    {
        return [
            'default' => [[], 0, "hello, world\n", ''],
            'name' => [['umpty'], 0, "hello, umpty\n", ''],
            'help' => [['--help'], 0, "usage: %A\n", ''],
            'short help' => [['-h'], 0, "usage: %A\n", ''],
            'help whatever follows' => [['umpty', '--help'], 0, "usage: %A\n", ''],
            'end of the options' => [['--', '-x'], 0, "hello, -x\n", ''],
            'version' => [['--version'], 0, "%s\n", ''],
            'unknown option' => [['--nope'], 2, '', "template-php: unexpected argument --nope\nusage: %A\n"],
            'extra argument' => [['one', 'two'], 2, '', "template-php: unexpected argument two\nusage: %A\n"],
        ];
    }

    public function testReportsFailedOutput(): void
    {
        $stderr = new SplTempFileObject();

        self::assertSame(1, Cli::run(['template-php'], new SplFileObject(__FILE__), $stderr));
        self::assertStringStartsWith('template-php: ', self::written($stderr));
    }

    public function testKeepsTheExitCodeWhenErrorsCannotBeWritten(): void
    {
        self::assertSame(2, Cli::run(['template-php', '--nope'], new SplTempFileObject(), new SplFileObject(__FILE__)));
    }

    private static function written(SplFileObject $file): string
    {
        $file->rewind();

        return (string) $file->fread(1024);
    }
}
