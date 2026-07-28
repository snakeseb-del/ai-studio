<?php
$root = realpath(__DIR__ . '/../../');
$it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root));
$result = [];
foreach ($it as $f) {
    if (!$f->isFile()) continue;
    $name = $f->getFilename();
    if (substr($name, -9) === '.bak.audit') {
        $bak = $f->getPathname();
        $orig = substr($bak,0,-9);
        $r = ['backup'=>$bak,'original'=>$orig,'backup_exists'=>true,'original_exists'=>file_exists($orig)];
        $r['backup_sha1']=@hash_file('sha1',$bak);
        $r['orig_sha1']= $r['original_exists'] ? @hash_file('sha1',$orig) : null;
        $r['backup_size']=filesize($bak);
        $r['orig_size']=$r['original_exists'] ? filesize($orig) : null;
        $r['backup_head']=implode("\n", array_slice(file($bak),0,8));
        $r['orig_head']=$r['original_exists'] ? implode("\n", array_slice(file($orig),0,8)) : null;
        $result[]=$r;
    }
}
echo json_encode($result, JSON_PRETTY_PRINT);
