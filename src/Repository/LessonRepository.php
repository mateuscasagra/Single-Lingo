<?php
namespace Repository;

use Exception;

class LessonRepository
{
    private const FILE = Data . '/Lessons.json';

    public function getExercises(string $idioma): array
    {
        if (!file_exists(self::FILE)) {
            throw new Exception('Arquivo de lições não encontrado');
        }
        $json = file_get_contents(self::FILE);
        $data = json_decode($json, true);
        $list = $data[$idioma] ?? [];
        if (!is_array($list) || empty($list)) {
            throw new Exception('Nenhuma lição para o idioma informado');
        }
        return $list;
    }
}