<?php
// Routes for settings
return array (
  '/settings' => '\\AIStudio\\Modules\\Settings\\Controller::index',
  '/admin/settings' => '\\AIStudio\\Modules\\Settings\\Controller::adminList',
  '/api/settings' => '\\AIStudio\\Modules\\Settings\\Controller::apiGet',
);

