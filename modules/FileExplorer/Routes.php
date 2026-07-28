<?php
return [
    '/ai-studio/file-explorer' => [\AIStudio\Modules\FileExplorer\Controller::class, 'index'],
    '/ai-studio/file-explorer/api' => [\AIStudio\Modules\FileExplorer\Controller::class, 'apiAction'],
];
