<?php
header("Content-Type: application/json");

require 'db.php';

try {
    // Only allow POST
    if ($_SERVER["REQUEST_METHOD"] !== "POST") {
        echo json_encode([
            "status" => "error",
            "message" => "Invalid request method"
        ]);
        exit;
    }

    // Get inputs
    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $message = trim($_POST["message"] ?? "");

    // Validation
    if (strlen($name) < 2) {
        echo json_encode(["status" => "error", "message" => "Name too short"]);
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(["status" => "error", "message" => "Invalid email"]);
        exit;
    }

    if (strlen($message) < 10) {
        echo json_encode(["status" => "error", "message" => "Message too short"]);
        exit;
    }

    // Insert
    $stmt = $conn->prepare(
        "INSERT INTO messages (name, email, message) VALUES (:name, :email, :message)"
    );

    $stmt->execute([
        ":name" => $name,
        ":email" => $email,
        ":message" => $message
    ]);

    // Get auto ID
    $id = $conn->lastInsertId();

    // Success JSON
    echo json_encode([
        "status" => "success",
        "name" => $name,
        "id" => $id
    ]);

} catch (Throwable $e) {
    // Always return JSON on error
    http_response_code(500);
    echo json_encode([
        "status" => "error",
        "message" => "Server error"
    ]);
}
