<?php
header('Content-Type: application/json; charset=utf-8');
$data = json_decode(file_get_contents(__DIR__.'/../data/products.json'), true);
$q = isset($_GET['q']) ? trim($_GET['q']) : '';
$min = isset($_GET['min_price']) ? floatval($_GET['min_price']) : null;
$max = isset($_GET['max_price']) ? floatval($_GET['max_price']) : null;
$page = max(1, intval($_GET['page'] ?? 1));
$per = max(1, min(50, intval($_GET['per_page'] ?? 5)));

$filtered = array_filter($data, function($p) use ($q,$min,$max){
  $ok = true;
  if ($q !== '') $ok = $ok && stripos($p['name'], $q) !== false;
  if (!is_null($min)) $ok = $ok && $p['price'] >= $min;
  if (!is_null($max)) $ok = $ok && $p['price'] <= $max;
  return $ok;
});
$total = count($filtered);
$items = array_slice(array_values($filtered), ($page-1)*$per, $per);
echo json_encode(['items'=>$items,'total'=>$total,'page'=>$page,'per_page'=>$per], JSON_PRETTY_PRINT);
