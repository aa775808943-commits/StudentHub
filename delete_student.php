<?php

require_once __DIR__ . "/auth.php";

requstLogin();

if ($_SERVER["REQUEST_METHOD"] !== "POST") {

    header("Allow: POST");

    http_response_code(405);

    exit("Invalid request");
}

try {

    require __DIR__ . "/db.php";

    requstAdmin($conn);

    $token = $_POST["csrf_token"] ?? "";

    if (!is_string($token) ||
        !isset($_SESSION["csrf_token"]) ||
        !hash_equals($_SESSION["csrf_token"], $token)) {

        http_response_code(403);

        exit("Invalid security token");
    }

    $id = filter_var(
        $_POST["id"] ?? "",
        FILTER_VALIDATE_INT,
        ["options" => [
            "min_range" => 1,
            "max_range" => 2147483647
        ]]
    );

    if ($id === false) {

        http_response_code(400);

        exit("Invalid student ID");
    }

    $sql = "DELETE FROM dbo.Students
            WHERE StudentID = ?";

    $stmt = $conn->prepare($sql);

    $stmt->execute([$id]);

    if ($stmt->rowCount() === 0) {

        http_response_code(404);

        exit("Student not found");
    }

    header("Location: students.php", true, 303);

    exit;

} catch (PDOException $e) {

    $errorCode = (int)($e->errorInfo[1] ?? 0);

    if ($errorCode === 547) {

        http_response_code(409);

        exit("Cannot delete student due to related records");
    }

    error_log($e->getMessage());

    http_response_code(500);

    exit("Failed to delete student");
}