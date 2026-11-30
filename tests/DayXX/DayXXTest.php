<?php

declare(strict_types=1);

namespace Tests\DayXX;

use Aoc\DayXX\DayXX;
use Aoc\Util\Input;
use PHPUnit\Framework\TestCase;

class DayXXTest extends TestCase
{
    public function testPart1Example(): void
    {
        $input = Input::readStrings(__DIR__ . '/example.txt');
        $this->assertSame(0, new DayXX()->part1($input));
    }

    public function testPart1Real(): void
    {
        $input = Input::readStrings(__DIR__ . '/input.txt');

        echo "\n";
        echo "--------------------------\n";
        echo "Answer to Day 01 Part One\n";
        echo new DayXX()->part1($input);
        echo "\n--------------------------\n";
        $this->assertSame(0, 0);
    }

    public function testPart2Example(): void
    {
        $input = Input::readStrings(__DIR__ . '/example.txt');
        $this->assertSame(0, new DayXX()->part2($input));
    }

    public function testPart2Real(): void
    {
        $input = Input::readStrings(__DIR__ . '/input.txt');

        echo "\n";
        echo "--------------------------\n";
        echo "Answer to Day 01 Part Two\n";
        echo new DayXX()->part2($input);
        echo "\n--------------------------\n";
        $this->assertSame(0, 0);
    }
}
