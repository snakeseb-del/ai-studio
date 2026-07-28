<?php
// Routes for scheduler
return array (
  '/scheduler' => '\\AIStudio\\Modules\\Scheduler\\Controller::index',
  '/admin/scheduler' => '\\AIStudio\\Modules\\Scheduler\\Controller::adminList',
  '/api/scheduler' => '\\AIStudio\\Modules\\Scheduler\\Controller::apiGet',
);

