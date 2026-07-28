<?php
return [
  '/admin' => '\\AIStudio\\Modules\\Admin\\Controller::index',
  '/admin/admin' => '\\AIStudio\\Modules\\Admin\\Controller::adminList',
  '/admin/login' => '\\AIStudio\\Modules\\Admin\\Controller::login',
  '/admin/logout' => '\\AIStudio\\Modules\\Admin\\Controller::logout',
  '/admin/change-password' => '\\AIStudio\\Modules\\Admin\\Controller::changePassword',
  '/admin/profile' => '\\AIStudio\\Modules\\Admin\\Controller::profile',
];
