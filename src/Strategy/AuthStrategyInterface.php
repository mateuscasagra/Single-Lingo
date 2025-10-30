<?php
namespace Strategy;

interface AuthStrategyInterface
{
    public function validate(string $input, string $stored): bool;
    public function hash(string $input): string;
}