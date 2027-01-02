<?php

declare(strict_types=1);

namespace MLD\Converter;

use MLD\Enum\Fields;

/**
 * Converts countries data to CSV format
 */
class CsvConverter extends AbstractConverter
{

    public function convert(array $countries): string
    {
        $rows = [];
        $headers = [];
        foreach ($countries as $country) {
            $country = $this->extractCurrencyCodes($country);
            $country = $this->extractLanguages($country);
            $row = $this->flatten($this->removeNativeNames($country));
            // JSON member order can vary. Collect each field in first-seen order.
            $headers += array_fill_keys(array_keys($row), '');
            $rows[] = $row;
        }

        $lines = [$this->csvLine(array_keys($headers))];
        foreach ($rows as $row) {
            $lines[] = $this->csvLine(array_replace($headers, $row));
        }
        return implode(PHP_EOL, $lines) . PHP_EOL;
    }

    private function csvLine(array $fields): string
    {
        return '"' . implode('","', array_map(
            static fn($value) => str_replace('"', '""', (string) $value),
            $fields
        )) . '"';
    }

    /**
     * Special case for currencies, use keys only
     */
    private function extractCurrencyCodes(array $country): array
    {
        if (isset($country[Fields::CURRENCIES->value])) {
            $country[Fields::CURRENCIES->value] = array_keys($country[Fields::CURRENCIES->value]);
        }
        return $country;
    }

    private function extractLanguages(array $country): array
    {
        if (isset($country[Fields::LANGUAGES->value])) {
            $country[Fields::LANGUAGES->value] = array_values($country[Fields::LANGUAGES->value]);
        }
        return $country;
    }

    /**
     * Remove `name.native` field to prevent inconsistent column count between countries
     */
    private function removeNativeNames(array $country): array
    {
        if (isset($country[Fields::NAME->value][Fields::NAME_NATIVE->value])) {
            unset($country[Fields::NAME->value][Fields::NAME_NATIVE->value]);
        }
        return $country;
    }
}