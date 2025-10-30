<?php
namespace Observer;

interface ListenerInterface
{
    public function handle(string $event, array $payload = []): void;
}