<?php
// Routes for model-manager
return array (
  '/model-manager' => '\\AIStudio\\Modules\\ModelManager\\Controller::index',
  '/admin/model-manager' => '\\AIStudio\\Modules\\ModelManager\\Controller::adminList',
  '/api/model-manager' => '\\AIStudio\\Modules\\ModelManager\\Controller::apiGet',
);

