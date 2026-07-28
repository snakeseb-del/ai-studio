<?php
namespace AIStudio\Services;

/**
 * Very small service container for AI Studio.
 */
class ServiceContainer
{
    private array $services = [];
    private array $factories = [];

    public function set(string $name, $service): void
    {
        $this->services[$name] = $service;
    }

    public function setFactory(string $name, callable $factory): void
    {
        $this->factories[$name] = $factory;
    }

    public function has(string $name): bool
    {
        return array_key_exists($name, $this->services) || array_key_exists($name, $this->factories);
    }

    public function get(string $name)
    {
        if (array_key_exists($name, $this->services)) {
            return $this->services[$name];
        }
        if (array_key_exists($name, $this->factories)) {
            $service = call_user_func($this->factories[$name], $this);
            $this->services[$name] = $service;
            unset($this->factories[$name]);
            return $service;
        }
        throw new \RuntimeException("Service not found: $name");
    }
}
