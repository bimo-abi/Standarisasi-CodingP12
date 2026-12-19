<?php

declare(strict_types=1);

$min = isset($argv[1]) ? (float) $argv[1] : 80.0;
$clover = __DIR__ . '/../coverage/clover.xml';

if (!file_exists($clover)) {
    fwrite(STDERR, "coverage/clover.xml tidak ditemukan. Jalankan composer run test:coverage terlebih dahulu.\n");
    exit(1);
}

$xml = simplexml_load_file($clover);
$metrics = $xml->project->metrics;

$statements = (int) $metrics['statements'];
$coveredStatements = (int) $metrics['coveredstatements'];

$linePct = $statements > 0 ? $coveredStatements / $statements * 100 : 100;

printf("Coverage statements: %.2f%% (minimal %.0f%%)\n", $linePct, $min);

if ($linePct < $min) {
    fwrite(STDERR, "Coverage di bawah threshold.\n");
    exit(1);
}

echo "Coverage threshold terpenuhi.\n";