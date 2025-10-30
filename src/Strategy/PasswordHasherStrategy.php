<?php
namespace Strategy;

class PasswordHasherStrategy implements AuthStrategyInterface
{
    public function validate(string $input, string $stored): bool
    {
        return password_verify($input, $stored);
    }

    public function hash(string $input): string
    {
        return password_hash($input, PASSWORD_DEFAULT);
    }
}