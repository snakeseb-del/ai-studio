<?php
// Routes for Forum
return array (
  '/forum' => '\\AIStudio\\Modules\\Forum\\Controller::index',
  '/admin/forum' => '\\AIStudio\\Modules\\Forum\\Controller::adminList',
  '/api/forum' => '\\AIStudio\\Modules\\Forum\\Controller::apiGet',
);

