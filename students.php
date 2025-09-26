<<<<<<< HEAD
<?php
// students.php
require_once 'db.php';

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    // GET all or single by id (query ?id=)
    if (isset($_GET['id'])) {
        $id = intval($_GET['id']);
        $stmt = $conn->prepare("SELECT * FROM students WHERE student_id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $res = $stmt->get_result();
        echo json_encode($res->fetch_assoc());
        exit;
    } else {
        $result = $conn->query("SELECT * FROM students ORDER BY name");
        $rows = [];
        while ($r = $result->fetch_assoc()) $rows[] = $r;
        echo json_encode($rows);
        exit;
    }
}

if ($method === 'POST') {
    $data = getJsonBody();
    $name = $data['name'] ?? null;
    $reg_no = $data['reg_no'] ?? null;
    $course = $data['course'] ?? null;
    $year = isset($data['year_of_study']) ? intval($data['year_of_study']) : null;

    if (!$name || !$reg_no) {
        http_response_code(400);
        echo json_encode(["error" => "Missing required fields: name, reg_no"]);
        exit;
    }

    $stmt = $conn->prepare("INSERT INTO students (name, reg_no, course, year_of_study) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("sssi", $name, $reg_no, $course, $year);
    if ($stmt->execute()) {
        echo json_encode(["message" => "Student created", "student_id" => $stmt->insert_id]);
    } else {
        http_response_code(500);
        echo json_encode(["error" => $stmt->error]);
    }
    exit;
}

if ($method === 'PUT') {
    $data = getJsonBody();
    if (!isset($data['student_id'])) {
        http_response_code(400);
        echo json_encode(["error" => "student_id required"]);
        exit;
    }
    $id = intval($data['student_id']);
    $name = $data['name'] ?? null;
    $reg_no = $data['reg_no'] ?? null;
    $course = $data['course'] ?? null;
    $year = isset($data['year_of_study']) ? intval($data['year_of_study']) : null;

    $stmt = $conn->prepare("UPDATE students SET name=?, reg_no=?, course=?, year_of_study=? WHERE student_id=?");
    $stmt->bind_param("sssii", $name, $reg_no, $course, $year, $id);
    if ($stmt->execute()) {
        echo json_encode(["message" => "Student updated"]);
    } else {
        http_response_code(500);
        echo json_encode(["error" => $stmt->error]);
    }
    exit;
}

if ($method === 'DELETE') {
    // delete by id via query ?id=
    if (!isset($_GET['id'])) {
        http_response_code(400);
        echo json_encode(["error" => "id query parameter required"]);
        exit;
    }
    $id = intval($_GET['id']);
    $stmt = $conn->prepare("DELETE FROM students WHERE student_id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        echo json_encode(["message" => "Student deleted"]);
    } else {
        http_response_code(500);
        echo json_encode(["error" => $stmt->error]);
    }
    exit;
}
?>
=======
<?php
// students.php
require_once 'db.php';

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    // GET all or single by id (query ?id=)
    if (isset($_GET['id'])) {
        $id = intval($_GET['id']);
        $stmt = $conn->prepare("SELECT * FROM students WHERE student_id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $res = $stmt->get_result();
        echo json_encode($res->fetch_assoc());
        exit;
    } else {
        $result = $conn->query("SELECT * FROM students ORDER BY name");
        $rows = [];
        while ($r = $result->fetch_assoc()) $rows[] = $r;
        echo json_encode($rows);
        exit;
    }
}

if ($method === 'POST') {
    $data = getJsonBody();
    $name = $data['name'] ?? null;
    $reg_no = $data['reg_no'] ?? null;
    $course = $data['course'] ?? null;
    $year = isset($data['year_of_study']) ? intval($data['year_of_study']) : null;

    if (!$name || !$reg_no) {
        http_response_code(400);
        echo json_encode(["error" => "Missing required fields: name, reg_no"]);
        exit;
    }

    $stmt = $conn->prepare("INSERT INTO students (name, reg_no, course, year_of_study) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("sssi", $name, $reg_no, $course, $year);
    if ($stmt->execute()) {
        echo json_encode(["message" => "Student created", "student_id" => $stmt->insert_id]);
    } else {
        http_response_code(500);
        echo json_encode(["error" => $stmt->error]);
    }
    exit;
}

if ($method === 'PUT') {
    $data = getJsonBody();
    if (!isset($data['student_id'])) {
        http_response_code(400);
        echo json_encode(["error" => "student_id required"]);
        exit;
    }
    $id = intval($data['student_id']);
    $name = $data['name'] ?? null;
    $reg_no = $data['reg_no'] ?? null;
    $course = $data['course'] ?? null;
    $year = isset($data['year_of_study']) ? intval($data['year_of_study']) : null;

    $stmt = $conn->prepare("UPDATE students SET name=?, reg_no=?, course=?, year_of_study=? WHERE student_id=?");
    $stmt->bind_param("sssii", $name, $reg_no, $course, $year, $id);
    if ($stmt->execute()) {
        echo json_encode(["message" => "Student updated"]);
    } else {
        http_response_code(500);
        echo json_encode(["error" => $stmt->error]);
    }
    exit;
}

if ($method === 'DELETE') {
    // delete by id via query ?id=
    if (!isset($_GET['id'])) {
        http_response_code(400);
        echo json_encode(["error" => "id query parameter required"]);
        exit;
    }
    $id = intval($_GET['id']);
    $stmt = $conn->prepare("DELETE FROM students WHERE student_id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        echo json_encode(["message" => "Student deleted"]);
    } else {
        http_response_code(500);
        echo json_encode(["error" => $stmt->error]);
    }
    exit;
}
?>
>>>>>>> ba3f847faac4d00de63b1aa9452934534f4f3470
