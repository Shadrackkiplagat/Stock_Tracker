<<<<<<< HEAD
<?php
// db.php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    // CORS preflight
    http_response_code(200);
    exit;
}

$DB_HOST = "localhost";
$DB_USER = "root";
$DB_PASS = ""; // set your MySQL password
$DB_NAME = "equipment_db";

$conn = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(["error" => "DB connection failed: ".$conn->connect_error]);
    exit;
}

// helper: read JSON body
function getJsonBody() {
    $input = file_get_contents("php://input");
    if (!$input) return [];
    $data = json_decode($input, true);
    return is_array($data) ? $data : [];
}
?>
=======
<?php
// db.php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    // CORS preflight
    http_response_code(200);
    exit;
}

$DB_HOST = "localhost";
$DB_USER = "root";
$DB_PASS = ""; // set your MySQL password
$DB_NAME = "equipment_db";

$conn = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(["error" => "DB connection failed: ".$conn->connect_error]);
    exit;
}

// helper: read JSON body
function getJsonBody() {
    $input = file_get_contents("php://input");
    if (!$input) return [];
    $data = json_decode($input, true);
    return is_array($data) ? $data : [];
}
?>
>>>>>>> ba3f847faac4d00de63b1aa9452934534f4f3470
