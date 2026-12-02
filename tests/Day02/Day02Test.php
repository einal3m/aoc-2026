<?php

declare(strict_types=1);

namespace Tests\Day02;

use Aoc\Day02\Day02;
use Aoc\Util\Input;
use PHPUnit\Framework\TestCase;

class Day02Test extends TestCase
{
    public function testPart1Example(): void
    {
        $this->assertSame(16, new Day02()->part1("obbvb"));
        $this->assertSame(11, new Day02()->part1("roygbv"));
        $this->assertSame(30, new Day02()->part1("vbgyor"));
        $this->assertSame(35, new Day02()->part1("vvvvvv"));
    }

    public function testPart1Real(): void
    {
        $input = Input::readStrings(__DIR__ . '/input.txt');

        echo "\n";
        echo "--------------------------\n";
        echo "Answer to Day 02 Part One\n";
        echo new Day02()->part1($input[0]);
        echo "\n--------------------------\n";
        $this->assertSame(0, 0);
    }

    public function testPart2Example(): void
    {
        $this->assertSame(32, new Day02()->part2("rybryb"));
        $this->assertSame(33, new Day02()->part2("vrvbvg"));
        $this->assertSame(55, new Day02()->part2("groovyyoyo"));
        $this->assertSame(103, new Day02()->part2("roygbvroygbvroygbv"));
    }

    public function testPart2Real(): void
    {
        $input = Input::readStrings(__DIR__ . '/input.txt');

        echo "\n";
        echo "--------------------------\n";
        echo "Answer to Day 02 Part Two\n";
        echo new Day02()->part2($input[0]);
        echo "\n--------------------------\n";
        $this->assertSame(0, 0);
    }
}
