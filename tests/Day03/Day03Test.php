<?php

declare(strict_types=1);

namespace Tests\Day03;

use Aoc\Day03\Day03;
use Aoc\Util\Input;
use PHPUnit\Framework\TestCase;

class Day03Test extends TestCase
{
    public function testPart1Example(): void
    {
        $test1 = ["#...#", ".....", ".....", ".....", "#...#"];
        $test2 = [".#..#", ".....", ".....", ".#..#", "....."];
        $test3 = [".....", ".....", ".##..", ".##..", "....."];
        $test4 = ["#.###", ".##.#", "##.##", ".#.#.", ".##.#"];
        $test5 = ["#..#", ".##.", ".##.", "#..#"];
        $test6 = ["#...#", ".....", "..#.#", ".....", "#.#.#"];
        $test7 = ["#...#..", ".......", "..#...#", ".......", "#...#..", ".......", "..#...#"];
        $test8 = [".##..", ".##.#", ".....", "#.##.", "..##."];
        $test9 = ["#.#.#", ".....", "#.#.#", ".....", "#.#.#"];
        $test10 = ["#####", "#####", "#####", "#####", "#####"];

        $this->assertSame(1, new Day03()->part1($test1));
        $this->assertSame(1, new Day03()->part1($test2));
        $this->assertSame(1, new Day03()->part1($test3));
        $this->assertSame(1, new Day03()->part1($test4));
        $this->assertSame(2, new Day03()->part1($test5));
        $this->assertSame(2, new Day03()->part1($test6));
        $this->assertSame(2, new Day03()->part1($test7));
        $this->assertSame(2, new Day03()->part1($test8));
        $this->assertSame(5, new Day03()->part1($test9));
        $this->assertSame(30, new Day03()->part1($test10));
    }

    public function testPart1Real(): void
    {
        $input = Input::readStrings(__DIR__ . '/input.txt');

        echo "\n";
        echo "--------------------------\n";
        echo "Answer to Day 03 Part One\n";
        echo new Day03()->part1($input);
        echo "\n--------------------------\n";
        $this->assertSame(0, 0);
    }

    public function testPart2Example(): void
    {
        $test1 = ["#...#", ".....", ".....", ".....", "#...#"];
        $test2 = [".#...", "....#", ".....", "#....", "...#."];
        $test3 = ["..#..", ".....", "#...#", ".....", "..#.."];
        $test4 = ["....#..", ".......", "#......", ".......", "......#", ".......", "..#...."];
        $test5 = ["#..#..#", ".......", ".......", "#..#..#", ".......", ".......", "#..#..#"];
        $test6 = ["..#....", "....#..", ".#....#", "...#...", "#....#.", "..#....", "....#.."];
        $test7 = ["#.###", ".##.#", "##.##", ".#.#.", ".##.#"];
        $test8 = ["#######", "#######", "#######", "#######", "#######", "#######", "#######"];


        $this->assertSame(1, new Day03()->part2($test1));
        $this->assertSame(1, new Day03()->part2($test2));
        $this->assertSame(1, new Day03()->part2($test3));
        $this->assertSame(1, new Day03()->part2($test4));
        $this->assertSame(6, new Day03()->part2($test5));
        $this->assertSame(6, new Day03()->part2($test6));
        $this->assertSame(5, new Day03()->part2($test7));
        $this->assertSame(196, new Day03()->part2($test8));
    }

    public function testPart2Real(): void
    {
        $input = Input::readStrings(__DIR__ . '/input.txt');

        echo "\n";
        echo "--------------------------\n";
        echo "Answer to Day 03 Part Two\n";
        echo new Day03()->part2($input);
        echo "\n--------------------------\n";
        $this->assertSame(0, 0);
    }
}
