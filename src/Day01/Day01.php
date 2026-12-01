<?php

declare(strict_types=1);

namespace Aoc\Day01;

class Day01
{
    /**
     * Day 01, part 1
     *
     * @param list<int> $input the puzzle input
     * @return int the answer to the puzzle
     */
    public function part1(array $input): int
    {
        $counts = array_count_values($input);
        arsort($counts);
        return array_product(array_keys(array_slice($counts, 0, 3, true)));
    }

    /**
     * Day 01, part 2
     *
     * @param list<int> $input the puzzle input
     * @return int the answer to the puzzle
     */
    public function part2(array $input): int
    {
        $counts = array_count_values($input);
        asort($counts);
        return array_product(array_keys(array_slice($counts, 0, 3, true)));
    }
}
