<?php
namespace AIStudio\Modules\Blog;

use AIStudio\Services\ServiceContainer;

class Service
{
    public function __construct(ServiceContainer $c){ }

    public function getSampleData(): array
    {
        return ['items' => [['id'=>1,'title'=>'Hello']], 'generated' => date('c')];
    }
}
