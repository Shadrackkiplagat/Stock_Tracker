<<<<<<< HEAD
<?php
// equipments.php
require_once 'db.php';
$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    if (isset($_GET['id'])) {
        $id = intval($_GET['id']);
        $stmt = $conn->prepare("SELECT * FROM equipments WHERE equipment_id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $res = $stmt->get_result();
        echo json_encode($res->fetch_assoc());
        exit;
    } else {
        $res = $conn->query("SELECT * FROM equipments ORDER BY name");
        $rows = [];
        while ($r = $res->fetch_assoc()) $rows[] = $r;
        echo json_encode($rows);
        exit;
    }
}

if ($method === 'POST') {
    $data = getJsonBody();
    $name = $data['name'] ?? null;
    $desc = $data['description'] ?? null;
    $quantity = isset($data['quantity']) ? intval($data['quantity']) : 0;

    if (!$name) {
        http_response_code(400);
        echo json_encode(["error" => "name required"]);
        exit;
    }
    $stmt = $conn->prepare("INSERT INTO equipments (name, description, quantity) VALUES (?, ?, ?)");
    $stmt->bind_param("ssi", $name, $desc, $quantity);
    if ($stmt->execute()) {
        echo json_encode(["message" => "Equipment added", "equipment_id" => $stmt->insert_id]);
    } else {
        http_response_code(500);
        echo json_encode(["error" => $stmt->error]);
    }
    exit;
}

if ($method === 'PUT') {
    $data = getJsonBody();
    if (!isset($data['equipment_id'])) {
        http_response_code(400);
        echo json_encode(["error" => "equipment_id required"]);
        exit;
    }
    $id = intval($data['equipment_id']);
    $name = $data['name'] ?? null;
    $desc = $data['description'] ?? null;
    $quantity = isset($data['quantity']) ? intval($data['quantity']) : null;

    $stmt = $conn->prepare("UPDATE equipments SET name=?, description=?, quantity=? WHERE equipment_id=?");
    $stmt->bind_param("ssii", $name, $desc, $quantity, $id);
    if ($stmt->execute()) {
        echo json_encode(["message" => "Equipment updated"]);
    } else {
        http_response_code(500);
        echo json_encode(["error" => $stmt->error]);
    }
    exit;
}

if ($method === 'DELETE') {
    if (!isset($_GET['id'])) {
        http_response_code(400);
        echo json_encode(["error" => "id required"]);
        exit;
    }
    $id = intval($_GET['id']);
    $stmt = $conn->prepare("DELETE FROM equipments WHERE equipment_id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        echo json_encode(["message" => "Equipment deleted"]);
    } else {
        http_response_code(500);
        echo json_encode(["error" => $stmt->error]);
    }
    exit;
}
?>
=======
<?php
// equipments.php
require_once 'db.php';
$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    if (isset($_GET['id'])) {
        $id = intval($_GET['id']);
        $stmt = $conn->prepare("SELECT * FROM equipments WHERE equipment_id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $res = $stmt->get_result();
        echo json_encode($res->fetch_assoc());
        exit;
    } else {
        $res = $conn->query("SELECT * FROM equipments ORDER BY name");
        $rows = [];
        while ($r = $res->fetch_assoc()) $rows[] = $r;
        echo json_encode($rows);
        exit;
    }
}

if ($method === 'POST') {
    $data = getJsonBody();
    $name = $data['name'] ?? null;
    $desc = $data['description'] ?? null;
    $quantity = isset($data['quantity']) ? intval($data['quantity']) : 0;

    if (!$name) {
        http_response_code(400);
        echo json_encode(["error" => "name required"]);
        exit;
    }
    $stmt = $conn->prepare("INSERT INTO equipments (name, description, quantity) VALUES (?, ?, ?)");
    $stmt->bind_param("ssi", $name, $desc, $quantity);
    if ($stmt->execute()) {
        echo json_encode(["message" => "Equipment added", "equipment_id" => $stmt->insert_id]);
    } else {
        http_response_code(500);
        echo json_encode(["error" => $stmt->error]);
    }
    exit;
}

if ($method === 'PUT') {
    $data = getJsonBody();
    if (!isset($data['equipment_id'])) {
        http_response_code(400);
        echo json_encode(["error" => "equipment_id required"]);
        exit;
    }
    $id = intval($data['equipment_id']);
    $name = $data['name'] ?? null;
    $desc = $data['description'] ?? null;
    $quantity = isset($data['quantity']) ? intval($data['quantity']) : null;

    $stmt = $conn->prepare("UPDATE equipments SET name=?, description=?, quantity=? WHERE equipment_id=?");
    $stmt->bind_param("ssii", $name, $desc, $quantity, $id);
    if ($stmt->execute()) {
        echo json_encode(["message" => "Equipment updated"]);
    } else {
        http_response_code(500);
        echo json_encode(["error" => $stmt->error]);
    }
    exit;
}

if ($method === 'DELETE') {
    if (!isset($_GET['id'])) {
        http_response_code(400);
        echo json_encode(["error" => "id required"]);
        exit;
    }
    $id = intval($_GET['id']);
    $stmt = $conn->prepare("DELETE FROM equipments WHERE equipment_id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        echo json_encode(["message" => "Equipment deleted"]);
    } else {
        http_response_code(500);
        echo json_encode(["error" => $stmt->error]);
    }
    exit;
}
?>
>>>>>>> ba3f847faac4d00de63b1aa9452934534f4f3470
