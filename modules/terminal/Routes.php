<?php
// Routes for terminal
return array (
  '/terminal' => '\\AIStudio\\Modules\\Terminal\\Controller::index',
  '/admin/terminal' => '\\AIStudio\\Modules\\Terminal\\Controller::adminList',
  '/api/terminal' => '\\AIStudio\\Modules\\Terminal\\Controller::apiGet',
  '/api/terminal/stream/output' => '\\AIStudio\\Modules\\Terminal\\StreamController::streamOutput',
  '/api/terminal/stream/status' => '\\AIStudio\\Modules\\Terminal\\StreamController::streamStatus',
);

