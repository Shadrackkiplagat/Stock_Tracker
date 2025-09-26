<?php
require_once "db.php";
header('Content-Type: application/json');

try {
    $data = [];

    // Total students
    $res = $conn->query("SELECT COUNT(*) AS totalStudents FROM students");
    $data['totalStudents'] = $res->fetch_assoc()['totalStudents'] ?? 0;

    // Total equipment
    $res = $conn->query("SELECT COUNT(*) AS totalEquipment FROM equipments");
    $data['totalEquipment'] = $res->fetch_assoc()['totalEquipment'] ?? 0;

    // Reports counts by status
    $res = $conn->query("SELECT 
        COUNT(*) AS totalReports,
        SUM(status='issued') AS issued,
        SUM(status='returned') AS returned,
        SUM(status='issued' AND DATEDIFF(NOW(), issue_date) > 14) AS overdue
        FROM reports"
    );
    $row = $res->fetch_assoc();
    $data['totalReports'] = $row['totalReports'] ?? 0;
    $data['issuedReports'] = $row['issued'] ?? 0;
    $data['returnedReports'] = $row['returned'] ?? 0;
    $data['overdueReports'] = $row['overdue'] ?? 0;

    echo json_encode($data);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}

$conn->close();
?>
