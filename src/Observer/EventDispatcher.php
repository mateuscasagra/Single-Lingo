<?php
namespace Observer;

class EventDispatcher
{
    /** @var array<string, ListenerInterface[]> */
    private static array $listeners = [];

    public static function addListener(string $event, ListenerInterface $listener): void
    {
        self::$listeners[$event][] = $listener;
    }

    public static function dispatch(string $event, array $payload = []): void
    {
        foreach (self::$listeners[$event] ?? [] as $listener) {
            $listener->handle($event, $payload);
        }
    }
}