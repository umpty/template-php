<?php

declare(strict_types=1);

namespace Umpty\TemplatePhp;

use Composer\InstalledVersions;
use ErrorException;
use SplFileObject;

final class Cli
{
    private const string CLOSED_PIPE = PHP_OS_FAMILY === 'Windows' ? 'errno=22 ' : 'errno=32 ';
    private const string USAGE = <<<'TEXT'
        usage: template-php [--help] [--version] [name]

        exit codes: 0 done, 1 failed, 2 wrong usage
        example: template-php world

        TEXT;

    /**
     * @param list<string> $arguments
     */
    public static function run(array $arguments, SplFileObject $output, SplFileObject $errors): int
    {
        set_error_handler(static function (int $severity, string $message, string $file, int $line): never {
            throw new ErrorException($message, severity: $severity, filename: $file, line: $line);
        }, E_WARNING | E_NOTICE);
        try {
            return self::greet($arguments, $output, $errors);
        } catch (ErrorException $error) {
            if (str_contains($error->getMessage(), self::CLOSED_PIPE)) {
                return 0;
            }
            self::report($errors, "{$error->getMessage()}\n");

            return 1;
        } finally {
            restore_error_handler();
        }
    }

    /**
     * @param list<string> $arguments
     */
    private static function greet(array $arguments, SplFileObject $output, SplFileObject $errors): int
    {
        $given = array_slice($arguments, 1);
        $end = array_search('--', $given, true);
        $before = $end === false ? $given : array_slice($given, 0, $end);
        $option = array_find($before, static fn(string $argument): bool => str_starts_with($argument, '-'));
        if ($option === '--help' || $option === '-h') {
            $output->fwrite(self::USAGE);

            return 0;
        }
        if ($option === '--version') {
            $output->fwrite(InstalledVersions::getPrettyVersion('umpty/template-php') . "\n");

            return 0;
        }
        $names = $end === false ? $given : [...$before, ...array_slice($given, $end + 1)];
        $wrong = $option ?? $names[1] ?? null;
        if ($wrong !== null) {
            self::report($errors, "unexpected argument {$wrong}\n" . self::USAGE);

            return 2;
        }
        $output->fwrite(Greeter::greet($names[0] ?? 'world') . "\n");

        return 0;
    }

    /**
     * When stderr is closed too, the exit code is all that is left to tell.
     */
    private static function report(SplFileObject $errors, string $text): void
    {
        try {
            $errors->fwrite("template-php: {$text}");
        } catch (ErrorException) {
            return;
        }
    }
}
