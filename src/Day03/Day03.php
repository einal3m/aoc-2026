<?php

declare(strict_types=1);

namespace Aoc\Day03;

class Day03
{
    public function part1(array $input): int
    {
        $grid = $this->parseInput($input);
        $width = strlen($input[0]);
        $count = 0;

        foreach ($grid as $point) {
            $topcornerX = $point->x;
            $topcornerY = $point->y;

            foreach (range(1, $width - $topcornerX) as $inc) {
                if (
                    isset($grid[new Point($topcornerX + $inc, $topcornerY)->key()]) &&
                    isset($grid[new Point($topcornerX, $topcornerY + $inc)->key()]) &&
                    isset($grid[new Point($topcornerX + $inc, $topcornerY + $inc)->key()])
                ) {
                    $count += 1;
                }
            }
        }

        return $count;
    }

    public function part2(array $input): int
    {
        $grid = $this->parseInput($input);
        $count = 0;
        $n = count($grid);
        $orderedGrid = array_values($grid);

        for ($i = 0; $i < $n; $i++) {
            for ($j = $i + 1; $j < $n; $j++) {
                $topLeft = $orderedGrid[$i];
                $topRight = $orderedGrid[$j];

                $xDiff = $topRight->x - $topLeft->x; // 3
                $yDiff = $topRight->y - $topLeft->y; // 1

                $bottomLeft = new Point($topLeft->x - $yDiff, $topLeft->y + $xDiff);
                $bottomRight = new Point($topRight->x - $yDiff, $topRight->y + $xDiff);

                if (
                    isset($grid[$bottomRight->key()]) &&
                    isset($grid[$bottomLeft->key()])
                ) {
                    $count += 1;
                }
            }
        }

        return $count / 2;
    }

    private function parseInput(array $input): array
    {
        $grid = [];
        foreach ($input as $y => $line) {
            foreach (str_split($line) as $x => $char) {
                if ($char === '#') {
                    $point = new Point($x, $y);
                    $grid[$point->key()] = $point;
                }
            }
        }

        return $grid;
    }
}

class Point
{
    public function __construct(
        public readonly int $x,
        public readonly int $y,
    ) {}

    public function key(): string
    {
        return "(" . $this->x . "," . $this->y . ")";
    }
}
