<?php
namespace Strategy;

class ExactMatchStrategy implements AnswerStrategyInterface
{
    public function isCorrect(string $userAnswer, string $expected): bool
    {
        return trim(mb_strtolower($userAnswer)) === trim(mb_strtolower($expected));
    }
}