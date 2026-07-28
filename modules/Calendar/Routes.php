<?php
// Routes for Calendar
return array (
  '/calendar' => '\\AIStudio\\Modules\\Calendar\\Controller::index',
  '/admin/calendar' => '\\AIStudio\\Modules\\Calendar\\Controller::adminList',
  '/api/calendar' => '\\AIStudio\\Modules\\Calendar\\Controller::apiGet',
);

