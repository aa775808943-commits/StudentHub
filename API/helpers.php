<?php

function sendJson(array $data, int $status = 200): void
{
    $json = json_encode(
        $data,
        JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR
    );

    http_response_code($status);

    header("Content-Type: application/json; charset=UTF-8");

    echo $json;

    exit;
}


function requireApiLogin(): void
{
    if (!isset($_SESSION["user_id"])) {

        sendJson([
            "success" => false,
            "message" => "Authentication required"
        ], 401);
    }
}


function requireApiAdmin(PDO $conn): void
{
    requireApiLogin();

    $sql = "SELECT Role FROM dbo.Users
            WHERE UserID = ?";

    $stmt = $conn->prepare($sql);

    $stmt->execute([$_SESSION["user_id"]]);

    $role = $stmt->fetchColumn();

    $stmt->closeCursor();

    if ($role !== "Admin") {

        sendJson([
            "success" => false,
            "message" => "Access denied"
        ], 403);
    }
}


function requireCsrf(): void
{
    $token = $_SERVER["HTTP_X_CSRF_TOKEN"] ?? "";

    if (!isset($_SESSION["csrf_token"]) ||
        !hash_equals($_SESSION["csrf_token"], $token)) {

        sendJson([
            "success" => false,
            "message" => "Invalid security token"
        ], 403);
    }
}


function readJsonBody(): array
{
    $contentType = $_SERVER["CONTENT_TYPE"] ?? "";

    $contentType = strtolower(
        trim(explode(";", $contentType, 2)[0])
    );

    if ($contentType !== "application/json") {

        sendJson([
            "success" => false,
            "message" => "JSON content required"
        ], 415);
    }

    $rawData = file_get_contents("php://input");

    if ($rawData === false) {

        sendJson([
            "success" => false,
            "message" => "Failed to read request"
        ], 500);
    }

    try {

        $data = json_decode(
            $rawData,
            false,
            512,
            JSON_THROW_ON_ERROR
        );

    } catch (JsonException $e) {

        sendJson([
            "success" => false,
            "message" => "Invalid JSON"
        ], 400);
    }

    if (!is_object($data)) {

        sendJson([
            "success" => false,
            "message" => "JSON object required"
        ], 400);
    }

    return (array)$data;
}