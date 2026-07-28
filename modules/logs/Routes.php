<?php
// Routes for logs
return array (
  '/logs' => '\\AIStudio\\Modules\\Logs\\Controller::index',
  '/admin/logs' => '\\AIStudio\\Modules\\Logs\\Controller::adminList',
  '/api/logs' => '\\AIStudio\\Modules\\Logs\\Controller::apiGet',
);

