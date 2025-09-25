<?php
// activities.php
require_once 'db.php';

$sql = "SELECT a.id, s.name AS student_name, e.name AS equipment_name, 
               a.action, a.activity_time
        FROM activity_log a
        JOIN students s ON a.student_id = s.student_id
        JOIN equipments e ON a.equipment_id = e.equipment_id
        ORDER BY a.activity_time DESC
        LIMIT 10";

$res = $conn->query($sql);
$activities = [];

while ($row = $res->fetch_assoc()) {
    $activities[] = [
        "id" => $row['id'],
        "name" => $row['student_name'],
        "action" => ucfirst($row['action']) . " " . $row['equipment_name'],
        "time" => $row['activity_time'],
        "avatar" => "https://placehold.co/40x40"
    ];
}

header('Content-Type: application/json');
echo json_encode($activities);
