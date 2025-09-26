<<<<<<< HEAD
<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}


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

if ($res) {
    while ($row = $res->fetch_assoc()) {
        $activities[] = [
            "id" => $row['id'],
            "student_name" => $row['student_name'],
            "action" => $row['action'],
            "time" => $row['activity_time'],
            "avatar" => "https://i.pravatar.cc/40?u=" . $row['id'] // random avatar
        ];
    }
}

header('Content-Type: application/json');
echo json_encode($activities);
=======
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
>>>>>>> ba3f847faac4d00de63b1aa9452934534f4f3470
