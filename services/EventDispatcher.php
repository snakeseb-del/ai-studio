<?php
namespace AIStudio\Services;

class EventDispatcher
{
    /** @var array<string, array<int, callable>> */
    private array $listeners = [];

    public function addListener(string $eventName, callable $listener, int $priority = 0): void
    {
        $this->listeners[$eventName][$priority][] = $listener;
        // keep priority order
        krsort($this->listeners[$eventName]);
    }

    public function removeListener(string $eventName, callable $listener): void
    {
        if (empty($this->listeners[$eventName])) return;
        foreach ($this->listeners[$eventName] as $priority => $list) {
            foreach ($list as $i => $l) {
                if ($l === $listener) {
                    unset($this->listeners[$eventName][$priority][$i]);
                }
            }
        }
    }

    public function dispatch(string $eventName, ?Event $event = null): Event
    {
        if ($event === null) {
            $event = new Event($eventName, []);
        }
        if (!empty($this->listeners[$eventName])) {
            foreach ($this->listeners[$eventName] as $priority => $list) {
                foreach ($list as $listener) {
                    try {
                        call_user_func($listener, $event);
                    } catch (\Throwable $e) {
                        // swallow to avoid breaking host app; logging available via Logger
                    }
                    if ($event->isPropagationStopped()) {
                        return $event;
                    }
                }
            }
        }
        return $event;
    }
}
