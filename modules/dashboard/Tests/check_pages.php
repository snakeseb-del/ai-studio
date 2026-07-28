<?php
require_once dirname(__DIR__, 3) . '/bootstrap.php';
$c = new AIStudio\Modules\Dashboard\Controller();
$o = $c->index();
$checks = ['overview','system-health','activity-monitor','statistics','quick-actions','recent-projects','notifications'];
foreach ($checks as $p) {
    echo (strpos($o, 'data-page="' . $p . '"') !== false ? "OK:$p\n" : "MISSING:$p\n");
}
echo "WIDGET_TOGGLES:" . (strpos($o, 'widget-toggle') !== false ? "FOUND\n" : "MISSING\n");
echo "WIDGET_COUNT:";
preg_match_all('/class="dashboard-card widget"/', $o, $m);
echo count($m[0]) . "\n";
