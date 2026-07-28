<?php
// Routes for Shop
return array (
  '/shop' => '\\AIStudio\\Modules\\Shop\\Controller::index',
  '/admin/shop' => '\\AIStudio\\Modules\\Shop\\Controller::adminList',
  '/api/shop' => '\\AIStudio\\Modules\\Shop\\Controller::apiGet',
);

