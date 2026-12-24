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
            $errors->fwrite("template-php: {$error->getMessage()}\n");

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
        $name = $arguments[1] ?? 'world';
        if ($name === '--help' || $name === '-h') {
            $output->fwrite(self::USAGE);

            return 0;
        }
        if ($name === '--version') {
            $output->fwrite(InstalledVersions::getPrettyVersion('umpty/template-php') . "\n");

            return 0;
        }
        if (count($arguments) > 2 || str_starts_with($name, '-')) {
            $errors->fwrite(self::USAGE);

            return 2;
        }
        $output->fwrite(Greeter::greet($name) . "\n");

        return 0;
    }
}
