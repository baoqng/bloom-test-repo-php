<?php
declare(strict_types=1);

class App
{
    private const MIN_AGE = 0;
    private const MAX_AGE = 120;

    public function validateAge(int $age): bool
    {
        return $age >= self::MIN_AGE && $age <= self::MAX_AGE;
    }
}