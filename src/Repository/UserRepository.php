<?php
namespace Repository;

use Exception;

class UserRepository implements RepositoryInterface
{
    private const FILE = Data . '/Usuarios.json';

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
        if ($ok === false) throw new Exception('Falha ao persistir dados');
    }

    public function get(string $telefone): array
    {
        $all = $this->readAll();
        if (!array_key_exists($telefone, $all)) {
            throw new Exception('Usuario não encontrado');
        }
        return $all[$telefone];
    }

    public function insert(array $dados): bool
    {
        $telefone = $dados['telefone'] ?? null;
        if (!$telefone) throw new Exception('Campo telefone é obrigatório');
        $all = $this->readAll();
        if (array_key_exists($telefone, $all)) {
            throw new Exception('Usuario já cadastrado');
        }
        $all[$telefone] = $dados;
        $this->writeAll($all);
        return true;
    }

    public function updateField(string $telefone, string $campo, mixed $valor): bool
    {
        $all = $this->readAll();
        if (!array_key_exists($telefone, $all)) {
            throw new Exception('Usuario não encontrado');
        }
        $all[$telefone][$campo] = $valor;
        $this->writeAll($all);
        return true;
    }

    public function delete(string $telefone): bool
    {
        $all = $this->readAll();
        if (!array_key_exists($telefone, $all)) {
            throw new Exception('Usuario não encontrado');
        }
        unset($all[$telefone]);
        $this->writeAll($all);
        return true;
    }

    public function listAll(): array
    {
        return $this->readAll();
    }
}