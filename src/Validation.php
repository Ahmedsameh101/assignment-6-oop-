<?php
declare(strict_types=1);


class Validation
{
    public static function validateEmail(string $email): bool
    {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }

    public static function validatePassword(string $password): bool
    {
        $hasUpper   = (bool) preg_match('/[A-Z]/', $password);
        $hasLower   = (bool) preg_match('/[a-z]/', $password);
        $hasDigit   = (bool) preg_match('/[0-9]/', $password);
        $hasSpecial = (bool) preg_match('/[^A-Za-z0-9]/', $password);

        return strlen($password) >= 8 && $hasUpper && $hasLower && $hasDigit && $hasSpecial;
    }

    public static function validateUsername(string $username): bool
    {
        return (bool) preg_match('/^[A-Za-z0-9_]{3,20}$/', $username);
    }

    public static function validatePhone(string $phone): bool
    {
        return (bool) preg_match('/^\+?[0-9]{7,15}$/', str_replace([' ', '-'], '', $phone));
    }

    public static function validateRequired(string $value): bool
    {
        return trim($value) !== '';
    }

    public static function validateIntRange(string $value, int $min, int $max): bool
    {
        if (!preg_match('/^-?\d+$/', $value)) {
            return false;
        }
        $number = (int) $value;
        return $number >= $min && $number <= $max;
    }
}
