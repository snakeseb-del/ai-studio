<?php
// Routes for memory-manager
return array (
  '/memory-manager' => '\\AIStudio\\Modules\\MemoryManager\\Controller::index',
  '/admin/memory-manager' => '\\AIStudio\\Modules\\MemoryManager\\Controller::adminList',
  '/api/memory-manager' => '\\AIStudio\\Modules\\MemoryManager\\Controller::apiGet',
);

