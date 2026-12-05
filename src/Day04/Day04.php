<?php

declare(strict_types=1);

namespace Aoc\Day04;

class Day04
{
    private const string WILDCARD = '?';

    public function part1(array $input): int
    {
        $count = 0;

        foreach ($input as $barcode) {
            $minimum = 0;
            for ($i = 1; $i < strlen($barcode); $i++) {
                $splits = str_split($barcode, $i);
                $matching = true;
                for ($j = 0; $j < strlen($splits[0]); $j++) {
                    $found = array_find($splits, fn(string $split) => $this->charAt($split, $j) !== self::WILDCARD);
                    if ($found === null) {
                        continue;
                    }
                    $first_char = $found[$j];
                    $all_matching = array_all($splits, fn(string $split) => $this->charAt($split, $j) === $first_char || $this->charAt($split, $j) === self::WILDCARD);
                    if (!$all_matching) {
                        $matching = false;
                        break;
                    }
                }
                if ($matching) {
                    $minimum += strlen($splits[0]);
                    break;
                }
            }

            if ($minimum === 0) {
                $minimum = strlen($barcode);
            }

            $count += $minimum;
        }

        return $count;
    }

    private function charAt(string $word, int $i): string
    {
        return ($word[$i] ?? self::WILDCARD);
    }

    public function part2(array $input): int
    {
        $barcode = implode($input);

        return $this->part1([$barcode]);
    }
}
