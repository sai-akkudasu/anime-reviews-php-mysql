<?php
header("Content-Type: application/json");

// Database connection
$host = "localhost";
$db   = "anime_reviews_db";
$user = "root";
$pass = "sai1234567";  // Your MySQL password
$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die(json_encode(["error" => "Database connection failed"]));
}

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case "GET":
        $result = $conn->query("SELECT * FROM anime");
        $data = [];
        while($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
        echo json_encode($data);
        break;

    case "POST":
        $input = json_decode(file_get_contents("php://input"), true);
        $stmt = $conn->prepare("INSERT INTO anime (title, genre, description) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $input['title'], $input['genre'], $input['description']);
        $stmt->execute();
        echo json_encode(["id" => $stmt->insert_id, "title" => $input['title'], "genre" => $input['genre'], "description" => $input['description']]);
        break;

    case "PUT":
        $input = json_decode(file_get_contents("php://input"), true);
        $stmt = $conn->prepare("UPDATE anime SET title=?, genre=?, description=? WHERE id=?");
        $stmt->bind_param("sssi", $input['title'], $input['genre'], $input['description'], $input['id']);
        $stmt->execute();
        echo json_encode($input);
        break;

    case "DELETE":
        $input = json_decode(file_get_contents("php://input"), true);
        $stmt = $conn->prepare("DELETE FROM anime WHERE id=?");
        $stmt->bind_param("i", $input['id']);
        $stmt->execute();
        echo json_encode(["message" => "Anime deleted"]);
        break;
}

$conn->close();
?>