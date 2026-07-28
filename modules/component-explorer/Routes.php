<?php
// Routes for component-explorer
return array (
  '/component-explorer' => '\\AIStudio\\Modules\\ComponentExplorer\\Controller::index',
  '/admin/component-explorer' => '\\AIStudio\\Modules\\ComponentExplorer\\Controller::adminList',
  '/api/component-explorer' => '\\AIStudio\\Modules\\ComponentExplorer\\Controller::apiGet',
);

