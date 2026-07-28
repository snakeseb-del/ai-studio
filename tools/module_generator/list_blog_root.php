<?php
$files = array_values(array_filter(scandir(__DIR__ . '/../../modules/Blog'), function($f){ return is_file(__DIR__ . '/../../modules/Blog/' . $f); }));
echo json_encode($files, JSON_PRETTY_PRINT);
