<?php

namespace Session;

class UserSession
{
    private const SESSIONS_FILE = Data . "/Sessions.json"; // padroniza com arquivo existente
    private static ?UserSession $instance = null;
    private ?string $current = null;

    private function __construct() {}

    public static function getInstance(): UserSession
    {
        if (!self::$instance) {
            self::$instance = new self();
            self::$instance->current = self::readCurrent();
        }
        return self::$instance;
    }

    private static function readAll(): array
    {
        if (!file_exists(self::SESSIONS_FILE)) return [];
        $json = file_get_contents(self::SESSIONS_FILE);
        $data = json_decode($json, true);
        return is_array($data) ? $data : [];
    }

    private static function readCurrent(): ?string
    {
        $data = self::readAll();
        return $data['current'] ?? null;
    }

    private static function writeAll(array $data): void
    {
        file_put_contents(self::SESSIONS_FILE, json_encode($data, JSON_PRETTY_PRINT), LOCK_EX);
    }

    public function login(string $telefone): void
    {
        $this->current = $telefone;
        $data = self::readAll();
        $data['current'] = $telefone;
        self::writeAll($data);
    }

    public function current(): ?string
    {
        return $this->current;
    }

    public function logout(): void
    {
        $this->current = null;
        $data = self::readAll();
        unset($data['current']);
        self::writeAll($data);
    }
}