<?php
// Routes for CRM
return array (
  '/crm' => '\\AIStudio\\Modules\\CRM\\Controller::index',
  '/admin/crm' => '\\AIStudio\\Modules\\CRM\\Controller::adminList',
  '/api/crm' => '\\AIStudio\\Modules\\CRM\\Controller::apiGet',
);

