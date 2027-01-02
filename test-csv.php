<?php

declare(strict_types=1);

use MLD\Converter\CsvConverter;

require __DIR__ . '/vendor/autoload.php';

// JSON object member order must not move values between CSV columns.
$countries = [
    ['cca3' => 'ABW', 'name' => ['common' => 'Aruba']],
    ['name' => ['common' => 'Afghanistan'], 'cca3' => 'AFG'],
    ['cca3' => 'TST', 'name' => ['common' => 'A "quoted", name']],
];
$csv = (new CsvConverter())->convert($countries);
$lines = explode(PHP_EOL, rtrim($csv, PHP_EOL));
if (array_shift($lines) !== '"cca3","name.common"' || count($lines) !== count($countries)) {
    throw new RuntimeException('Unexpected CSV header or row count');
}
foreach ($countries as $index => $country) {
    if (str_getcsv($lines[$index], ',', '"', '') !== [$country['cca3'], $country['name']['common']]) {
        throw new RuntimeException('Incorrect CSV fields for ' . $country['cca3']);
    }
}
