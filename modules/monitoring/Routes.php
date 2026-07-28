<?php
// Routes for monitoring
return array (
  '/monitoring' => '\\AIStudio\\Modules\\Monitoring\\Controller::index',
  '/admin/monitoring' => '\\AIStudio\\Modules\\Monitoring\\Controller::adminList',
  '/api/monitoring' => '\\AIStudio\\Modules\\Monitoring\\Controller::apiGet',
);

