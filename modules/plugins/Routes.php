<?php
// Routes for plugins
return array (
  '/plugins' => '\\AIStudio\\Modules\\Plugins\\Controller::index',
  '/admin/plugins' => '\\AIStudio\\Modules\\Plugins\\Controller::adminList',
  '/api/plugins' => '\\AIStudio\\Modules\\Plugins\\Controller::apiGet',
);

