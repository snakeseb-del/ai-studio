<?php
// Routes for ai-chat
return array (
  '/ai-chat' => '\\AIStudio\\Modules\\AiChat\\Controller::index',
  '/admin/ai-chat' => '\\AIStudio\\Modules\\AiChat\\Controller::adminList',
  '/api/ai-chat' => '\\AIStudio\\Modules\\AiChat\\Controller::apiGet',
);

