<?php
// Routes for plugin-manager
return array (
  '/plugin-manager' => '\\AIStudio\\Modules\\PluginManager\\Controller::index',
  '/admin/plugin-manager' => '\\AIStudio\\Modules\\PluginManager\\Controller::adminList',
  '/api/plugin-manager' => '\\AIStudio\\Modules\\PluginManager\\Controller::apiGet',
);

