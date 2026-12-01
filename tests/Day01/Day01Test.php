<?php

declare(strict_types=1);

namespace Tests\Day01;

use Aoc\Day01\Day01;
use Aoc\Util\Input;
use PHPUnit\Framework\TestCase;

class Day01Test extends TestCase
{
    public function testPart1Example(): void
    {
        $input = Input::readNumbers(__DIR__ . '/example.txt');
        $this->assertSame(186276, new Day01()->part1($input));
    }

    public function testPart1Real(): void
    {
        $input = Input::readNumbers(__DIR__ . '/input.txt');

        echo "\n";
        echo "--------------------------\n";
        echo "Answer to Day 01 Part One\n";
        echo new Day01()->part1($input);
        echo "\n--------------------------\n";
        $this->assertSame(0, 0);
    }

    public function testPart2Example(): void
    {
        $input = Input::readNumbers(__DIR__ . '/example.txt');
        $this->assertSame(193050, new Day01()->part2($input));
    }

    public function testPart2Real(): void
    {
        $input = Input::readNumbers(__DIR__ . '/input.txt');

        echo "\n";
        echo "--------------------------\n";
        echo "Answer to Day 01 Part Two\n";
        echo new Day01()->part2($input);
        echo "\n--------------------------\n";
        $this->assertSame(0, 0);
    }
}
