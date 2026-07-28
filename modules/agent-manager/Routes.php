<?php
// Routes for agent-manager
return array (
  '/agent-manager' => '\\AIStudio\\Modules\\AgentManager\\Controller::index',
  '/admin/agent-manager' => '\\AIStudio\\Modules\\AgentManager\\Controller::adminList',
  '/api/agent-manager' => '\\AIStudio\\Modules\\AgentManager\\Controller::apiGet',
);

