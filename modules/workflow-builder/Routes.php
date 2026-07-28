<?php
// Routes for workflow-builder
return array (
  '/workflow-builder' => '\\AIStudio\\Modules\\WorkflowBuilder\\Controller::index',
  '/admin/workflow-builder' => '\\AIStudio\\Modules\\WorkflowBuilder\\Controller::adminList',
  '/api/workflow-builder' => '\\AIStudio\\Modules\\WorkflowBuilder\\Controller::apiGet',
);

