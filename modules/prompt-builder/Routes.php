<?php
// Routes for prompt-builder
return array (
  '/prompt-builder' => '\\AIStudio\\Modules\\PromptBuilder\\Controller::index',
  '/admin/prompt-builder' => '\\AIStudio\\Modules\\PromptBuilder\\Controller::adminList',
  '/api/prompt-builder' => '\\AIStudio\\Modules\\PromptBuilder\\Controller::apiGet',
);

