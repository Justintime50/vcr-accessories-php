<?php

namespace VCRAccessories;

class CassetteScrubber
{
    /**
     * Scrub sensitive information from cassette files prior to persisting them to disk.
     *
     * @param array<array{string, mixed}> $scrubbers
     */
    public static function scrubCassette(array $scrubbers, mixed $data): mixed
    {
        if (is_array($data)) {
            foreach ($scrubbers as [$key, $replacement]) {
                $matched = !self::isList($data) && array_key_exists($key, $data);

                if ($matched) {
                    $data[$key] = $replacement;
                }

                foreach ($data as $index => $item) {
                    if (is_array($item) && (!$matched || (string) $index !== (string) $key)) {
                        $data[$index] = self::scrubCassette($scrubbers, $item);
                    }
                }
            }
        }

        return $data;
    }

    /**
     * Check if input is a list (eg: sequential array).
     *
     * PHP treats JSON objects (associative arrays) and lists (sequential arrays) as the
     * same thing (array), this function is used to determine what kind of array something is.
     */
    protected static function isList(mixed $array): bool
    {
        if (!is_array($array)) {
            return false;
        }

        foreach (array_keys($array) as $key) {
            if (!is_numeric($key)) {
                return false;
            }
        }

        return true;
    }
}
