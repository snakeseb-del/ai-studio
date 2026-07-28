<?php
// Routes for backup-manager
return array (
  '/backup-manager' => '\\AIStudio\\Modules\\BackupManager\\Controller::index',
  '/admin/backup-manager' => '\\AIStudio\\Modules\\BackupManager\\Controller::adminList',
  '/api/backup-manager' => '\\AIStudio\\Modules\\BackupManager\\Controller::apiGet',
);

