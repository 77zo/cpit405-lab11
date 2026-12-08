<?php
// Abdulaziz Bukhari - 2338742
declare(strict_types=1);

require_once __DIR__ . '/Database.php';

function closedRoomResults(string $code): ?array
{
    $query = db()->prepare("SELECT r.title AS room_title, r.round_no, n.title AS film_title, COUNT(v.voter) AS total
        FROM rooms r
        LEFT JOIN nominees n ON n.room = r.code AND n.active = 1
        LEFT JOIN votes v ON v.room = r.code AND v.round_no = r.round_no AND v.nominee = n.id
        WHERE r.code = ? AND r.phase = 'closed'
        GROUP BY r.title, r.round_no, n.id, n.title
        ORDER BY total DESC, n.id");
    $query->execute([$code]);
    $rows = $query->fetchAll(PDO::FETCH_ASSOC);
    if (!$rows) return null;

    $films = [];
    foreach ($rows as $row) {
        if ($row['film_title'] !== null) {
            $films[] = ['title' => $row['film_title'], 'votes' => (int) $row['total']];
        }
    }
    return ['title' => $rows[0]['room_title'], 'round' => (int) $rows[0]['round_no'], 'films' => $films];
}
