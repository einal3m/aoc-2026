<?php

declare(strict_types=1);

namespace Aoc\Day02;

class Day02
{
    private const array POSITIONS = [
        'r' => 1,
        'o' => 2,
        'y' => 3,
        'g' => 4,
        'b' => 5,
        'v' => 6
    ];

    /**
     * Day 02, part 1
     *
     * @param string $input the puzzle input
     * @return int the answer to the puzzle
     */
    public function part1(string $input): int
    {
        $pos = 'r';
        $count = 0;
        foreach (str_split($input) as $char) {
            $count += self::distance($pos, $char);
            $pos = $char;
        }

        return $count;
    }

    /**
     * Day 02, part 2
     *
     * @param string $input the puzzle input
     * @return int the answer to the puzzle
     */
    public function part2(string $input): int
    {
        $pos = 'r';
        $count = 0;
        $counts = array_count_values(str_split($input));

        foreach (['r', 'v', 'b', 'g', 'y', 'o'] as $key) {
            if (!isset($counts[$key])) {
                continue;
            }
            $count += self::distance($pos, $key) +  ($counts[$key] - 1) * 6;
            $pos = $key;
        }

        return $count;
    }

    static private function distance(string $from, string $to): int
    {
        if ($from === $to) {
            return 6;
        }
        return (6 + self::POSITIONS[$to] - self::POSITIONS[$from]) % 6;
    }
}
