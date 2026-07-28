<?php
// Routes for TestModule
return array (
  '/testmodule' => '\\AIStudio\\Modules\\TestModule\\Controller::index',
  '/admin/testmodule' => '\\AIStudio\\Modules\\TestModule\\Controller::adminList',
  '/api/testmodule' => '\\AIStudio\\Modules\\TestModule\\Controller::apiGet',
);

