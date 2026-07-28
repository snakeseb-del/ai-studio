<?php
// Routes for api-explorer
return array (
  '/api-explorer' => '\\AIStudio\\Modules\\ApiExplorer\\Controller::index',
  '/admin/api-explorer' => '\\AIStudio\\Modules\\ApiExplorer\\Controller::adminList',
  '/api/api-explorer' => '\\AIStudio\\Modules\\ApiExplorer\\Controller::apiGet',
);

