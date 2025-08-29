<?php
// Minimal, non sécurisé pour production : à utiliser uniquement pour test interne.
date_default_timezone_set('Europe/Paris');
$csv = __DIR__ . '/submissions.csv';
$fields = ['date'=>date('c'),'name'=>$_POST['name']??'','email'=>$_POST['email']??'','repo'=>$_POST['repo']??'','message'=>$_POST['message']??''];
$fp = fopen($csv, file_exists($csv)?'a':'w');
if (ftell($fp) === 0) { fputcsv($fp, array_keys($fields)); }
fputcsv($fp, array_values($fields));
fclose($fp);
header('Location: index.html?ok=1');
?>
