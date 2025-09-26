<<<<<<< HEAD
<?php
// issuance.php
require_once 'db.php';
$method = $_SERVER['REQUEST_METHOD'];

/**
 * Helper: log activity into activity_log and reports tables
 */
function logActivity($conn, $student_id, $equipment_id, $actionType) {
    // Get student + equipment names
    $stmt = $conn->prepare("
        SELECT s.name AS student_name, e.name AS equipment_name
        FROM students s, equipments e
        WHERE s.student_id=? AND e.equipment_id=?
    ");
    $stmt->bind_param("ii", $student_id, $equipment_id);
    $stmt->execute();
    $res = $stmt->get_result()->fetch_assoc();
    if (!$res) return null;

    $student_name   = $res['student_name'];
    $equipment_name = $res['equipment_name'];

    $return_date = NULL;
    if ($actionType === "issue") {
        $status = 'issued';
        $action = "Issued 1 {$equipment_name}";
    } elseif ($actionType === "return") {
        $status = 'returned';
        $action = "Returned 1 {$equipment_name}";
        $return_date = date("Y-m-d");
    } elseif ($actionType === "undo_return") {
        $status = 'issued';
        $action = "Undo return of {$equipment_name}";
    }

    // Insert into activity_log
    $stmtLog = $conn->prepare("
        INSERT INTO activity_log (student_id, equipment_id, action, activity_time) 
        VALUES (?, ?, ?, NOW())
    ");
    $stmtLog->bind_param("iis", $student_id, $equipment_id, $action);
    $stmtLog->execute();

    // Insert into reports
    $stmtReport = $conn->prepare("
        INSERT INTO reports (student_id, equipment_id, issue_date, return_date, status)
        VALUES (?, ?, NOW(), ?, ?)
    ");
    $stmtReport->bind_param("iiss", $student_id, $equipment_id, $return_date, $status);
    $stmtReport->execute();

    return [
        'activity_log_id' => $stmtLog->insert_id,
        'report_id'       => $stmtReport->insert_id
    ];
}

// ---------------- GET ----------------
if ($method === 'GET') {
    $sql = "SELECT i.issuance_id, i.student_id, s.name AS student_name, 
                   i.equipment_id, e.name AS equipment_name, 
                   i.issue_date, i.return_date, i.status
            FROM issuance i
            JOIN students s ON i.student_id = s.student_id
            JOIN equipments e ON i.equipment_id = e.equipment_id
            ORDER BY i.issue_date DESC";
    $res = $conn->query($sql);
    $rows = [];
    while ($r = $res->fetch_assoc()) $rows[] = $r;
    echo json_encode($rows);
    exit;
}

// ---------------- POST (ISSUE) ----------------
if ($method === 'POST') {
    $data = json_decode(file_get_contents("php://input"), true);
    $student_id   = intval($data['student_id'] ?? 0);
    $equipment_id = intval($data['equipment_id'] ?? 0);

    if (!$student_id || !$equipment_id) {
        http_response_code(400);
        echo json_encode(["error" => "student_id and equipment_id required"]);
        exit;
    }

    // check equipment availability
    $stmt = $conn->prepare("SELECT quantity FROM equipments WHERE equipment_id=?");
    $stmt->bind_param("i", $equipment_id);
    $stmt->execute();
    $res = $stmt->get_result()->fetch_assoc();
    if (!$res || $res['quantity'] <= 0) {
        http_response_code(400);
        echo json_encode(["error" => "No available items to issue"]);
        exit;
    }

    // insert issuance
    $issue_date = date("Y-m-d");
    $stmt = $conn->prepare("INSERT INTO issuance (student_id, equipment_id, issue_date, status) VALUES (?, ?, ?, 'issued')");
    $stmt->bind_param("iis", $student_id, $equipment_id, $issue_date);
    if (!$stmt->execute()) {
        http_response_code(500);
        echo json_encode(["error" => $stmt->error]);
        exit;
    }
    $issuance_id = $stmt->insert_id;

    // decrement equipment quantity
    $stmt2 = $conn->prepare("UPDATE equipments SET quantity = quantity - 1 WHERE equipment_id=?");
    $stmt2->bind_param("i", $equipment_id);
    $stmt2->execute();

    // log activity & reports
    logActivity($conn, $student_id, $equipment_id, "issue");

    echo json_encode(["message" => "Equipment issued", "issuance_id" => $issuance_id]);
    exit;
}

// ---------------- PUT (RETURN) ----------------
if ($method === 'PUT') {
    $data = json_decode(file_get_contents("php://input"), true);
    $issuance_id = intval($data['issuance_id'] ?? 0);
    if (!$issuance_id) {
        http_response_code(400);
        echo json_encode(["error" => "issuance_id required"]);
        exit;
    }

    $stmt = $conn->prepare("SELECT student_id, equipment_id, status FROM issuance WHERE issuance_id=?");
    $stmt->bind_param("i", $issuance_id);
    $stmt->execute();
    $res = $stmt->get_result()->fetch_assoc();
    if (!$res) {
        http_response_code(404);
        echo json_encode(["error" => "Issuance record not found"]);
        exit;
    }
    if ($res['status'] === 'returned') {
        http_response_code(400);
        echo json_encode(["error" => "Already returned"]);
        exit;
    }

    $student_id   = intval($res['student_id']);
    $equipment_id = intval($res['equipment_id']);
    $return_date  = date("Y-m-d");

    // update issuance
    $stmt = $conn->prepare("UPDATE issuance SET status='returned', return_date=? WHERE issuance_id=?");
    $stmt->bind_param("si", $return_date, $issuance_id);
    $stmt->execute();

    // increment equipment quantity
    $stmt2 = $conn->prepare("UPDATE equipments SET quantity = quantity + 1 WHERE equipment_id=?");
    $stmt2->bind_param("i", $equipment_id);
    $stmt2->execute();

    // log activity & reports
    logActivity($conn, $student_id, $equipment_id, "return");

    echo json_encode(["message" => "Equipment returned"]);
    exit;
}

// ---------------- PATCH (UNDO RETURN) ----------------
if ($method === 'PATCH') {
    $data = json_decode(file_get_contents("php://input"), true);
    $issuance_id = intval($data['issuance_id'] ?? 0);
    if (!$issuance_id) {
        http_response_code(400);
        echo json_encode(["error" => "issuance_id required"]);
        exit;
    }

    $stmt = $conn->prepare("SELECT student_id, equipment_id, status FROM issuance WHERE issuance_id=?");
    $stmt->bind_param("i", $issuance_id);
    $stmt->execute();
    $res = $stmt->get_result()->fetch_assoc();
    if (!$res) {
        http_response_code(404);
        echo json_encode(["error" => "Issuance record not found"]);
        exit;
    }
    if ($res['status'] === 'issued') {
        http_response_code(400);
        echo json_encode(["error" => "Item has not been returned yet"]);
        exit;
    }

    $student_id   = intval($res['student_id']);
    $equipment_id = intval($res['equipment_id']);

    // revert status back to issued
    $stmt = $conn->prepare("UPDATE issuance SET status='issued', return_date=NULL WHERE issuance_id=?");
    $stmt->bind_param("i", $issuance_id);
    $stmt->execute();

    // decrement equipment quantity again
    $stmt2 = $conn->prepare("UPDATE equipments SET quantity = quantity - 1 WHERE equipment_id=?");
    $stmt2->bind_param("i", $equipment_id);
    $stmt2->execute();

    // log activity & reports
    logActivity($conn, $student_id, $equipment_id, "undo_return");

    echo json_encode(["message" => "Return undone, item marked as issued again"]);
    exit;
}

// ---------------- DELETE ----------------
if ($method === 'DELETE') {
    $id = intval($_GET['id'] ?? 0);
    if (!$id) {
        http_response_code(400);
        echo json_encode(["error" => "id required"]);
        exit;
    }
    $stmt = $conn->prepare("DELETE FROM issuance WHERE issuance_id=?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        echo json_encode(["message" => "Issuance record deleted"]);
    } else {
        http_response_code(500);
        echo json_encode(["error" => $stmt->error]);
    }
    exit;
}
?>
=======
<?php
// issuance.php
require_once 'db.php';
$method = $_SERVER['REQUEST_METHOD'];

/**
 * Helper: log activity into activities table
 */
function logActivity($conn, $student_id, $equipment_id, $actionType) {
    // Get student + equipment names
    $stmt = $conn->prepare("
        SELECT s.name AS student_name, e.name AS equipment_name
        FROM students s, equipments e
        WHERE s.student_id=? AND e.equipment_id=?
    ");
    $stmt->bind_param("ii", $student_id, $equipment_id);
    $stmt->execute();
    $res = $stmt->get_result()->fetch_assoc();

    if (!$res) return null;

    $student_name   = $res['student_name'];
    $equipment_name = $res['equipment_name'];

    // Build action string
    $action = $actionType === "issue"
        ? "Issued 1 {$equipment_name}"
        : "Returned 1 {$equipment_name}";

    // Default avatar (replace later if you have student profile pics)
    $avatar = "https://placehold.co/100x100";

    // Insert into activities table
    $stmt2 = $conn->prepare("INSERT INTO activities (name, action, avatar) VALUES (?, ?, ?)");
    $stmt2->bind_param("sss", $student_name, $action, $avatar);
    $stmt2->execute();

    return $conn->insert_id;
}

// ---------------- GET ----------------
if ($method === 'GET') {
    $sql = "SELECT i.issuance_id, i.student_id, s.name AS student_name, 
                   i.equipment_id, e.name AS equipment_name, 
                   i.issue_date, i.return_date, i.status
            FROM issuance i
            JOIN students s ON i.student_id = s.student_id
            JOIN equipments e ON i.equipment_id = e.equipment_id
            ORDER BY i.issue_date DESC";
    $res = $conn->query($sql);
    $rows = [];
    while ($r = $res->fetch_assoc()) $rows[] = $r;
    echo json_encode($rows);
    exit;
}

// ---------------- POST (ISSUE) ----------------
if ($method === 'POST') {
    $data = json_decode(file_get_contents("php://input"), true);
    $student_id   = intval($data['student_id'] ?? 0);
    $equipment_id = intval($data['equipment_id'] ?? 0);

    if (!$student_id || !$equipment_id) {
        http_response_code(400);
        echo json_encode(["error" => "student_id and equipment_id required"]);
        exit;
    }

    // check equipment availability
    $stmt = $conn->prepare("SELECT quantity FROM equipments WHERE equipment_id=?");
    $stmt->bind_param("i", $equipment_id);
    $stmt->execute();
    $res = $stmt->get_result()->fetch_assoc();
    if (!$res || $res['quantity'] <= 0) {
        http_response_code(400);
        echo json_encode(["error" => "No available items to issue"]);
        exit;
    }

    // insert issuance
    $issue_date = date("Y-m-d");
    $stmt = $conn->prepare("INSERT INTO issuance (student_id, equipment_id, issue_date, status) VALUES (?, ?, ?, 'issued')");
    $stmt->bind_param("iis", $student_id, $equipment_id, $issue_date);
    if (!$stmt->execute()) {
        http_response_code(500);
        echo json_encode(["error" => $stmt->error]);
        exit;
    }
    $issuance_id = $stmt->insert_id;

    // decrement equipment quantity
    $stmt2 = $conn->prepare("UPDATE equipments SET quantity = quantity - 1 WHERE equipment_id=?");
    $stmt2->bind_param("i", $equipment_id);
    $stmt2->execute();

    // log activity
    logActivity($conn, $student_id, $equipment_id, "issue");

    echo json_encode(["message" => "Equipment issued", "issuance_id" => $issuance_id]);
    exit;
}

// ---------------- PUT (RETURN) ----------------
if ($method === 'PUT') {
    $data = json_decode(file_get_contents("php://input"), true);
    $issuance_id = intval($data['issuance_id'] ?? 0);
    if (!$issuance_id) {
        http_response_code(400);
        echo json_encode(["error" => "issuance_id required"]);
        exit;
    }

    $stmt = $conn->prepare("SELECT student_id, equipment_id, status FROM issuance WHERE issuance_id=?");
    $stmt->bind_param("i", $issuance_id);
    $stmt->execute();
    $res = $stmt->get_result()->fetch_assoc();
    if (!$res) {
        http_response_code(404);
        echo json_encode(["error" => "Issuance record not found"]);
        exit;
    }
    if ($res['status'] === 'returned') {
        http_response_code(400);
        echo json_encode(["error" => "Already returned"]);
        exit;
    }

    $student_id   = intval($res['student_id']);
    $equipment_id = intval($res['equipment_id']);
    $return_date  = date("Y-m-d");

    // update issuance
    $stmt = $conn->prepare("UPDATE issuance SET status='returned', return_date=? WHERE issuance_id=?");
    $stmt->bind_param("si", $return_date, $issuance_id);
    $stmt->execute();

    // increment equipment quantity
    $stmt2 = $conn->prepare("UPDATE equipments SET quantity = quantity + 1 WHERE equipment_id=?");
    $stmt2->bind_param("i", $equipment_id);
    $stmt2->execute();

    // log activity
    logActivity($conn, $student_id, $equipment_id, "return");

    echo json_encode(["message" => "Equipment returned"]);
    exit;
}

// ---------------- DELETE ----------------
if ($method === 'DELETE') {
    $id = intval($_GET['id'] ?? 0);
    if (!$id) {
        http_response_code(400);
        echo json_encode(["error" => "id required"]);
        exit;
    }
    $stmt = $conn->prepare("DELETE FROM issuance WHERE issuance_id=?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        echo json_encode(["message" => "Issuance record deleted"]);
    } else {
        http_response_code(500);
        echo json_encode(["error" => $stmt->error]);
    }
    exit;
}
?>
>>>>>>> ba3f847faac4d00de63b1aa9452934534f4f3470
