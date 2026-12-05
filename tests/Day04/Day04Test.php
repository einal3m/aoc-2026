<?php

declare(strict_types=1);

namespace Tests\Day04;

use Aoc\Day04\Day04;
use Aoc\Util\Input;
use PHPUnit\Framework\TestCase;

class Day04Test extends TestCase
{
    public function testPart1Example(): void
    {
        $input = Input::readStrings(__DIR__ . '/example1.txt');
        $this->assertSame(16, new Day04()->part1($input));
    }

    public function testPart1Real(): void
    {
        $input = Input::readStrings(__DIR__ . '/input.txt');

        echo "\n";
        echo "--------------------------\n";
        echo "Answer to Day 04 Part One\n";
        echo new Day04()->part1($input);
        echo "\n--------------------------\n";
        $this->assertSame(0, 0);
    }

    public function testPart2Example(): void
    {
        $input = Input::readStrings(__DIR__ . '/example2.txt');
        $this->assertSame(16, new Day04()->part2($input));
    }

    public function testPart2Real(): void
    {
        $input = Input::readStrings(__DIR__ . '/input.txt');

        echo "\n";
        echo "--------------------------\n";
        echo "Answer to Day 04 Part Two\n";
        echo new Day04()->part2($input);
        echo "\n--------------------------\n";
        $this->assertSame(0, 0);
    }
}
