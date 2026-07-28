<?php
// Routes for marketplace
return array (
  '/marketplace' => '\\AIStudio\\Modules\\Marketplace\\Controller::index',
  '/admin/marketplace' => '\\AIStudio\\Modules\\Marketplace\\Controller::adminList',
  '/api/marketplace' => '\\AIStudio\\Modules\\Marketplace\\Controller::apiGet',
);

