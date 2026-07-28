<?php
// Routes for registry
return array (
  '/registry' => '\\AIStudio\\Modules\\Registry\\Controller::index',
  '/admin/registry' => '\\AIStudio\\Modules\\Registry\\Controller::adminList',
  '/api/registry' => '\\AIStudio\\Modules\\Registry\\Controller::apiGet',
);

