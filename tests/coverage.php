<?php

declare(strict_types=1);

if (count($argv) !== 3 || !is_numeric($argv[2])) {
    fwrite(STDERR, "usage: coverage.php <clover file> <percent>\n");
    exit(2);
}

[, $file, $floor] = $argv;
$report = is_file($file) ? simplexml_load_file($file) : false;
$metrics = $report === false ? null : $report->project?->metrics;
if ($metrics === null) {
    fwrite(STDERR, "coverage: {$file} is not a Clover report\n");
    exit(2);
}

$lines = (int) $metrics['statements'];
$covered = (int) $metrics['coveredstatements'];
$percent = $lines === 0 ? 100.0 : 100 * $covered / $lines;
if ($percent < (float) $floor) {
    fwrite(STDERR, sprintf("coverage: %.2f%% of lines is below the floor of %s%%\n", $percent, $floor));
    exit(1);
}
