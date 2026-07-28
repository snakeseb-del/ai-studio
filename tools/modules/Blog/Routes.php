<?php
// Routes for Blog
return array (
  '/blog' => '\AIStudio\Modules\Blog\Controller::index',
  '/admin/blog' => '\AIStudio\Modules\Blog\Controller::adminList',
  '/api/blog' => '\AIStudio\Modules\Blog\Controller::apiGet',
);
