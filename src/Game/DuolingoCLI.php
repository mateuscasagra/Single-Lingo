<?php
namespace Game;

use Repository\LessonRepository;
use Repository\ProgressRepository;
use Session\UserSession;
use Strategy\ExactMatchStrategy;
use Observer\EventDispatcher;

class DuolingoCLI
{
    public function run(string $idioma): void
    {
        $session = UserSession::getInstance();
        $telefone = $session->current();
        if (!$telefone) {
            fwrite(STDERR, "Você precisa fazer login primeiro.\n");
            return;
        }

        $lessons = new LessonRepository();
        $progress = new ProgressRepository();
        $strategy = new ExactMatchStrategy();

        $exercicios = $lessons->getExercises($idioma);
        $state = $progress->getProgress($telefone, $idioma);
        $index = $state['index'];
        $score = $state['score'];

        echo "Iniciando lições de '{$idioma}' para {$telefone}.\n";
        echo "Digite sua resposta e pressione Enter.\n";
        echo "(Ctrl+C para sair a qualquer momento)\n\n";

        for (; $index < count($exercicios); $index++) {
            $ex = $exercicios[$index];
            echo "Q" . ($index + 1) . ": " . $ex['prompt'] . "\n> ";
            $resposta = trim(fgets(STDIN));

            $correta = $strategy->isCorrect($resposta, $ex['answer']);
            EventDispatcher::dispatch('exercise.answered', [
                'telefone' => $telefone,
                'idioma' => $idioma,
                'prompt' => $ex['prompt'],
                'user' => $resposta,
                'expected' => $ex['answer'],
                'correct' => $correta,
            ]);

            if ($correta) {
                $score++;
                echo "✔ Correto!\n\n";
            } else {
                echo "✘ Errado. Resposta correta: " . $ex['answer'] . "\n\n";
            }

            $progress->saveProgress($telefone, $idioma, $index + 1, $score);
        }

        EventDispatcher::dispatch('lesson.completed', [
            'telefone' => $telefone,
            'idioma' => $idioma,
            'total' => count($exercicios),
            'score' => $score,
        ]);

        echo "Lição concluída! Placar: {$score}/" . count($exercicios) . "\n";
    }
}