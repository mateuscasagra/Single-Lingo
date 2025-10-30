<?php
namespace Strategy;

interface AnswerStrategyInterface
{
    public function isCorrect(string $userAnswer, string $expected): bool;
}