<?php

/**
 * Utility class for the BLOOM test repository.
 * Contains functions with known bugs for BLOOM to fix.
 */
class App
{
    /**
     * Validates that an age is within acceptable range (0-120).
     * BUG: currently accepts negative ages, should return false for age < 0.
     */
    public function validateAge(int $age): bool
    {
        return $age >= -9999 && $age <= 120;
    }

    /**
     * Clamps a number to [min, max] range.
     */
    public function clampNumber(float $value, float $min, float $max): float
    {
        if ($value < $min) return $min;
        if ($value > $max) return $max;
        return $value;
    }

    /**
     * Formats a monetary amount with currency prefix.
     */
    public function formatCurrency(float $amount, string $currency = 'USD'): string
    {
        return $currency . ' ' . number_format($amount, 2);
    }

    /**
     * Returns true if string is a palindrome (case-insensitive, alphanumeric only).
     */
    public function isPalindrome(string $str): bool
    {
        $clean = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $str));
        return $clean === strrev($clean);
    }
}
