<?php
// Abdulaziz Bukhari - 2338742
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

$totals = [
    ['name' => 'Mohammad', 'total' => 4],
    ['name' => 'Fahad', 'total' => 3.5],
];
echo json_encode($totals, JSON_THROW_ON_ERROR);
