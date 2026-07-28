<?php
// Routes for notification-center
return array (
  '/notification-center' => '\\AIStudio\\Modules\\NotificationCenter\\Controller::index',
  '/admin/notification-center' => '\\AIStudio\\Modules\\NotificationCenter\\Controller::adminList',
  '/api/notification-center' => '\\AIStudio\\Modules\\NotificationCenter\\Controller::apiGet',
);

