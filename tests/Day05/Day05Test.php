<?php

declare(strict_types=1);

namespace Tests\Day05;

use Aoc\Day05\Day05;
use Aoc\Util\Input;
use PHPUnit\Framework\TestCase;

class Day05Test extends TestCase
{
    public function testPart1Example(): void
    {
        $input = "[9] [*9] [/2] [1->9] [oct] [bksp]";
        $this->assertSame(4268, new Day05()->part1($input));
    }

    public function testPart1Real(): void
    {
        $input = $input = Input::readStrings(__DIR__ . '/input.txt')[0];

        echo "\n";
        echo "--------------------------\n";
        echo "Answer to Day 05 Part One\n";
        echo new Day05()->part1($input);
        echo "\n--------------------------\n";
        $this->assertSame(0, 0);
    }

    public function testPart2Example(): void
    {
        $input = "[9] [*9] [/2] [1->9] [oct] [bksp]";
        $this->assertSame(35332647, new Day05()->part2($input));
    }

    public function testPart2Real(): void
    {
        $input = $input = Input::readStrings(__DIR__ . '/input.txt')[0];

        echo "\n";
        echo "--------------------------\n";
        echo "Answer to Day 05 Part Two\n";
        echo new Day05()->part2($input);
        echo "\n--------------------------\n";
        $this->assertSame(0, 0);
    }
}
