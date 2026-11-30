<?php

declare(strict_types=1);

namespace Aoc\Util;

use RuntimeException;

class Input
{
    /**
     * Read a puzzle input file and split it into strings.
     *
     * Trailing whitespace is trimmed first, so the final newline
     * doesn't produce an empty last element.
     *
     * @param string $path Absolute path to the input file.
     * @return list<string> One element per line, in order.
     * @throws RuntimeException If the file can't be read.
     */
    public static function readStrings(string $path): array
    {
        $input = file_get_contents($path);
        if ($input === false) {
            throw new RuntimeException('Could not read $path');
        }
        return explode("\n", trim($input));
    }


    /**
     * Read a puzzle input file and split it into numbers.
     *
     * Trailing whitespace is trimmed first, so the final newline
     * doesn't produce an empty last element.
     *
     * @param string $path Absolute path to the input file.
     * @return list<int> One element per line, in order.
     * @throws RuntimeException If the file can't be read.
     */
    public static function readNumbers(string $path): array
    {
        $lines = self::readStrings($path);
        return array_map('intval', $lines);
    }
}
