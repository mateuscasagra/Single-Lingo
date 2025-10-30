<?php
namespace Repository;

interface RepositoryInterface
{
    public function get(string $telefone): array;
    public function insert(array $dados): bool;
    public function updateField(string $telefone, string $campo, mixed $valor): bool;
    public function delete(string $telefone): bool;
    public function listAll(): array;
}