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

    if (
        !is_string($token) ||
        !isset($_SESSION["csrf_token"]) ||
        !hash_equals($_SESSION["csrf_token"], $token)
    ) {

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

    $studentNumber = $_POST["student_number"] ?? "";
    $fullname = $_POST["fullname"] ?? "";
    $email = $_POST["email"] ?? "";

    $departmentId = filter_var(
        $_POST["department_id"] ?? "",
        FILTER_VALIDATE_INT,
        ["options" => [
            "min_range" => 1,
            "max_range" => 2147483647
        ]]
    );
    if ($id === false || $departmentId === false) {
        exit("Invalid ID or department");
    }

    if (
        !is_string($studentNumber) ||
        !is_string($fullname) ||
        !is_string($email)
    ) {

        exit("Invalid input");
    }

    $studentNumber = trim($studentNumber);
    $fullname = trim($fullname);
    $email = trim($email);

    if (
        $studentNumber === "" ||
        $fullname === "" ||
        $email === ""
    ) {

        exit("All fields are required");
    }

    if (
        mb_strlen($studentNumber, "UTF-8") > 30 ||
        mb_strlen($fullname, "UTF-8") > 100
    ) {

        exit("Invalid field length");
    }

    if (
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        strlen($email) > 250
    ) {

        exit("Invalid email");
    }

    $sql = "UPDATE dbo.Students
            SET StudentNumber = ?,
                FullName = ?,
                Email = ?,
                DepartmentID = ?
            WHERE StudentID = ?";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        $studentNumber,
        $fullname,
        $email,
        $departmentId,
        $id
    ]);

    if ($stmt->rowCount() === 0) {

        http_response_code(404);
        exit("Student not found");
    }

    header("Location: students.php", true, 303);

    exit;
} catch (PDOException $e) {

    $errorCode = (int)($e->errorInfo[1] ?? 0);

    if (in_array($errorCode, [2601, 2627], true)) {

        http_response_code(409);
        exit("Student number already exists");
    } elseif ($errorCode === 547) {

        http_response_code(400);
        exit("Invalid department");
    } else {

        error_log($e->getMessage());

        http_response_code(500);
        exit("Failed to update student");
    }
}
