<?php
namespace Observer;

class UserEventLogger implements ListenerInterface
{
    public function handle(string $event, array $payload = []): void
    {
        $msg = sprintf('[%s] %s', strtoupper($event), json_encode($payload));
        error_log($msg);
    }
}