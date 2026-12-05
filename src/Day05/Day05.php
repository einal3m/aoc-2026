<?php

declare(strict_types=1);

namespace Aoc\Day05;

use Closure;

class Day05
{
    public function part1(string $input): int
    {
        $buttonFns = $this->parseInput($input);
        $result = [];
        foreach ($buttonFns as $firstFn) {
            foreach ($buttonFns as $secondFn) {
                foreach ($buttonFns as $thirdFn) {
                    $answer = $thirdFn($secondFn($firstFn(0)));
                    $result[$answer] = true;
                }
            }
        }
        return array_sum(array_keys($result));
    }

    public function part2(string $input): int
    {
        $buttonFns = $this->parseInput($input);
        $changes = false;
        $result[0] = true;

        do {
            $changes = false;
            foreach (array_keys($result) as $num) {
                foreach ($buttonFns as $button) {
                    $answer = $button($num);
                    if ($answer <= 9999 && !isset($result[$answer])) {
                        $changes = true;
                        $result[$answer] = $answer;
                    }
                }
            }
        } while ($changes);

        return array_sum(array_keys($result));
    }

    private function parseInput(string $input): array
    {
        $buttonFns = [];
        $buttonTexts = explode(' ', $input);

        foreach ($buttonTexts as $text) {
            if ($text === "[oct]") {
                $buttonFns[] = $this->octalDigitFn();
            } elseif ($text === "[bksp]") {
                $buttonFns[] = $this->deleteDigitFn();
            } elseif (preg_match('/\[(\d+)\]/', $text, $m)) {
                $buttonFns[] = $this->singleDigitFn((int) $m[1]);
            } elseif (preg_match('/\[\*(\d+)\]/', $text, $m)) {
                $buttonFns[] = $this->multiplyDigitFn((int) $m[1]);
            } elseif (preg_match('/\[\/(\d+)\]/', $text, $m)) {
                $buttonFns[] = $this->divideDigitFn((int) $m[1]);
            } elseif (preg_match('/\[(\d+)->(\d+)\]/', $text, $m)) {
                $buttonFns[] = $this->replaceDigitFn((int) $m[1], (int) $m[2]);
            }
        }

        return $buttonFns;
    }

    // [A]: When pressed, appends A to the displayed value. (If the displayed
    // value was 0, it is replaced with A instead.) So, if the screen currently
    // shows 0, pushing [3] once would change the value to 3, and pushing it a
    // second time would change the value to 33.
    private function singleDigitFn(int $A): Closure
    {
        return function (int $value) use ($A): int {
            if ($value === 0) {
                return $A;
            }
            return (int) ((string) $value . (string) $A);
        };
    }

    // [*A]: When pressed, multiplies the displayed value by A. If the screen
    // currently shows 0, pushing [*11] once would leave the value as 0; if the
    // screen currently shows 123, pushing [*11] would change the value to 1353.
    private function multiplyDigitFn(int $A): Closure
    {
        return function (int $value) use ($A): int {
            return $value * $A;
        };
    }

    // [/A]: When pressed, divides the displayed value by A, rounded down. If
    // the screen currently shows 118, pushing [/7] would change the value to
    // 16; pushing [/7] again would change the value to 2.
    private function divideDigitFn(int $A): Closure
    {
        return function (int $value) use ($A): int {
            return intdiv($value, $A);
        };
    }

    // [A->B]: When pressed, replaces all instances of A in the displayed value
    // with B. If the screen currently shows 101, pushing [1->8] would change
    // the value to 808. If the screen currently shows 0, pushing [0->8] would
    // change the value to 8.
    private function replaceDigitFn(int $A, int $B): Closure
    {
        return function (int $value) use ($A, $B): int {
            return (int) (str_replace((string) $A, (string) $B, (string) $value));
        };
    }

    // [oct]: When pressed, replaces the displayed value with the digits of its
    // octal representation. If the screen currently shows 123, pushing [oct]
    // would change the value to 173; pushing [oct] a second time would change
    // the value to 255.
    private function octalDigitFn(): Closure
    {
        return fn(int $value) => (int) (decoct($value));
    }

    // [bksp]: When pressed, removes the rightmost digit of the displayed value.
    // (If the displayed value only had one digit, the value becomes 0 instead.)
    // If the screen currently shows 26, pushing [bksp] would change the value
    // to 2; pushing [bksp] a second time would change the value to 0, and
    // pushing [bksp] again would leave the value as 0.
    private function deleteDigitFn(): Closure
    {
        return function (int $value): int {
            if ($value < 10) {
                return 0;
            }
            return intdiv($value, 10);
        };
    }
}
