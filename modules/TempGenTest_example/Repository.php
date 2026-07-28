<?php
namespace AIStudio\Modules\TempGenTestExample;

use AIStudio\Services\ServiceContainer;

class Repository
{
    public function __construct(ServiceContainer $c){ }

    public function findAll(): array
    {
        return [['id'=>1,'title'=>'Example post']];
    }
}
