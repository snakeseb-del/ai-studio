<?php
// Routes for ux-analyzer
return array (
  '/ux-analyzer' => '\\AIStudio\\Modules\\UxAnalyzer\\Controller::index',
  '/admin/ux-analyzer' => '\\AIStudio\\Modules\\UxAnalyzer\\Controller::adminList',
  '/api/ux-analyzer' => '\\AIStudio\\Modules\\UxAnalyzer\\Controller::apiGet',
);

