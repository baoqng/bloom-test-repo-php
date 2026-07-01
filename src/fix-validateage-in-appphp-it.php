<?php
declare(strict_types=1);

function validateAge(int $age): bool
{
    if ($age < 0 || $age > 150) {
        return false;
    }

    return true;
}