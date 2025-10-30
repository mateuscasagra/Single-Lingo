<?php
namespace Strategy;

class PlainAuthStrategy implements AuthStrategyInterface
{
    public function validate(string $input, string $stored): bool
    {
        return hash_equals($stored, $input);
    }

    public function hash(string $input): string
    {
        return $input;
    }
}