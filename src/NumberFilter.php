<?php

namespace Lw4;

class NumberFilter
{
    private array $numbers = [];

    public function addNumber(float $num): void
    {
        $this->numbers[] = $num;
    }

    public function getEven(): array
    {
        $result = [];
        foreach ($this->numbers as $n) {
            if ((int) $n % 2 === 0) {
                $result[] = $n;
            }
        }

        return $result;
    }

    public function getOdd(): array
    {
        $result = [];
        foreach ($this->numbers as $n) {
            if ((int) $n % 2 !== 0) {
                $result[] = $n;
            }
        }

        return $result;
    }

    public function getGreaterThan(float $value): array
    {
        $result = [];
        foreach ($this->numbers as $n) {
            if ($n > $value) {
                $result[] = $n;
            }
        }

        return $result;
    }
}
