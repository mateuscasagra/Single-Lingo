<?php
namespace Repository;

use Exception;

class ProgressRepository
{
    private const FILE = Data . '/Progress.json';

    private function readAll(): array
    {
        if (!file_exists(self::FILE)) return [];
        $json = file_get_contents(self::FILE);
        $data = json_decode($json, true);
        return is_array($data) ? $data : [];
    }

    private function writeAll(array $data): void
    {
        $ok = file_put_contents(self::FILE, json_encode($data, JSON_PRETTY_PRINT), LOCK_EX);
        if ($ok === false) throw new Exception('Falha ao persistir progresso');
    }

    public function getProgress(string $telefone, string $idioma): array
    {
        $all = $this->readAll();
        return $all[$telefone][$idioma] ?? ['index' => 0, 'score' => 0];
    }

    public function saveProgress(string $telefone, string $idioma, int $index, int $score): void
    {
        $all = $this->readAll();
        $all[$telefone][$idioma] = ['index' => $index, 'score' => $score];
        $this->writeAll($all);
    }

    public function resetProgress(string $telefone, string $idioma): void
    {
        $all = $this->readAll();
        $all[$telefone][$idioma] = ['index' => 0, 'score' => 0];
        $this->writeAll($all);
    }
}