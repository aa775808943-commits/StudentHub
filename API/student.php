<?php

require_once dirname(__DIR__) . "/auth.php";
require_once __DIR__ . "/helpers.php";

requireApiLogin();

$method = $_SERVER["REQUEST_METHOD"];

if (!in_array($method, ["GET", "POST", "PUT", "DELETE"], true)) {

    header("Allow: GET, POST, PUT, DELETE");

    sendJson([
        "success" => false,
        "message" => "Method not allowed"
    ], 405);
}


// Validate student data

function validateStudentData(array $data): array
{
    $studentNumber = $data["student_number"] ?? "";
    $fullname = $data["fullname"] ?? "";
    $email = $data["email"] ?? "";
    $departmentId = $data["department_id"] ?? "";

    if (
        !is_string($studentNumber) ||
        !is_string($fullname) ||
        !is_string($email) ||
        (!is_int($departmentId) &&
            !is_string($departmentId))
    ) {

        sendJson([
            "success" => false,
            "message" => "Invalid input"
        ], 400);
    }

    $studentNumber = trim($studentNumber);
    $fullname = trim($fullname);
    $email = trim($email);

    if (
        $studentNumber === "" ||
        $fullname === "" ||
        $email === "" ||
        $departmentId === ""
    ) {

        sendJson([
            "success" => false,
            "message" => "All fields are required"
        ], 400);
    }

    if (
        mb_strlen($studentNumber, "UTF-8") > 30 ||
        mb_strlen($fullname, "UTF-8") > 100
    ) {

        sendJson([
            "success" => false,
            "message" => "Invalid field length"
        ], 400);
    }

    if (
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        strlen($email) > 250
    ) {

        sendJson([
            "success" => false,
            "message" => "Invalid email"
        ], 400);
    }

    $departmentId = filter_var(
        $departmentId,
        FILTER_VALIDATE_INT,
        ["options" => [
            "min_range" => 1,
            "max_range" => 2147483647
        ]]
    );

    if ($departmentId === false) {

        sendJson([
            "success" => false,
            "message" => "Invalid department"
        ], 400);
    }

    return [
        $studentNumber,
        $fullname,
        $email,
        $departmentId
    ];
}


// Validate Student ID

$id = null;

if (isset($_GET["id"])) {

    $id = filter_var(
        $_GET["id"],
        FILTER_VALIDATE_INT,
        ["options" => [
            "min_range" => 1,
            "max_range" => 2147483647
        ]]
    );

    if ($id === false) {

        sendJson([
            "success" => false,
            "message" => "Invalid student ID"
        ], 400);
    }
}

if (($method === "PUT" || $method === "DELETE") &&
    $id === null
) {

    sendJson([
        "success" => false,
        "message" => "Student ID is required"
    ], 400);
}

if ($method === "POST" && $id !== null) {

    sendJson([
        "success" => false,
        "message" => "Do not provide an ID when creating a student"
    ], 400);
}


try {

    require dirname(__DIR__) . "/db.php";


    // Admin and CSRF protection

    if ($method !== "GET") {

        requireApiAdmin($conn);

        requireCsrf();
    }


    // GET: Read Students

    if ($method === "GET") {

        $sql = "SELECT
                    s.StudentID,
                    s.StudentNumber,
                    s.FullName,
                    s.Email,
                    d.DepartmentName
                FROM dbo.Students AS s
                INNER JOIN dbo.Departments AS d
                    ON s.DepartmentID = d.DepartmentID";

        if ($id !== null) {

            $sql .= " WHERE s.StudentID = ?";

            $stmt = $conn->prepare($sql);

            $stmt->execute([$id]);

            $student = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($student === false) {

                sendJson([
                    "success" => false,
                    "message" => "Student not found"
                ], 404);
            }

            sendJson([
                "success" => true,
                "data" => $student
            ]);
        }

        $sql .= " ORDER BY s.StudentID ASC";

        $stmt = $conn->prepare($sql);

        $stmt->execute();

        $students = $stmt->fetchAll(PDO::FETCH_ASSOC);

        sendJson([
            "success" => true,
            "count" => count($students),
            "data" => $students
        ]);
    }


    // POST: Create Student

    if ($method === "POST") {

        $data = readJsonBody();

        $values = validateStudentData($data);

        $sql = "INSERT INTO dbo.Students
                (StudentNumber, FullName, Email, DepartmentID)
                OUTPUT INSERTED.StudentID
                VALUES (?, ?, ?, ?)";

        $stmt = $conn->prepare($sql);

        $stmt->execute($values);

        $newId = $stmt->fetchColumn();

        $stmt->closeCursor();

        if ($newId === false) {

            sendJson([
                "success" => false,
                "message" => "Failed to retrieve student ID"
            ], 500);
        }

        header(
            "Location: student.php?id=" . (int)$newId,
            true,
            201
        );

        sendJson([
            "success" => true,
            "message" => "Student created successfully",
            "StudentID" => (int)$newId
        ], 201);
    }


    // PUT: Update Student

    if ($method === "PUT") {

        $data = readJsonBody();

        $values = validateStudentData($data);

        $values[] = $id;

        $sql = "UPDATE dbo.Students
                SET StudentNumber = ?,
                    FullName = ?,
                    Email = ?,
                    DepartmentID = ?
                WHERE StudentID = ?";

        $stmt = $conn->prepare($sql);

        $stmt->execute($values);

        if ($stmt->rowCount() === 0) {

            sendJson([
                "success" => false,
                "message" => "Student not found"
            ], 404);
        }

        sendJson([
            "success" => true,
            "message" => "Student updated successfully",
            "StudentID" => $id
        ]);
    }


    // DELETE: Delete Student

    if ($method === "DELETE") {

        $sql = "DELETE FROM dbo.Students
                WHERE StudentID = ?";

        $stmt = $conn->prepare($sql);

        $stmt->execute([$id]);

        if ($stmt->rowCount() === 0) {

            sendJson([
                "success" => false,
                "message" => "Student not found"
            ], 404);
        }

        sendJson([
            "success" => true,
            "message" => "Student deleted successfully",
            "StudentID" => $id
        ]);
    }
} catch (PDOException | JsonException $e) {

    if ($e instanceof PDOException) {

        $errorCode = (int)($e->errorInfo[1] ?? 0);

        if (in_array($errorCode, [2601, 2627], true)) {

            sendJson([
                "success" => false,
                "message" => "Student number already exists"
            ], 409);
        }

        if ($errorCode === 547) {

            if ($method === "DELETE") {

                sendJson([
                    "success" => false,
                    "message" => "Cannot delete related student"
                ], 409);
            }

            sendJson([
                "success" => false,
                "message" => "Invalid department"
            ], 400);
        }
    }

    error_log($e->getMessage());

    sendJson([
        "success" => false,
        "message" => "Server error"
    ], 500);
}
// // the endpoint :نقطة الوصول المحددة الى خدمة برمجية
// // json: تنسيق نصي لتبادل البيانات بين البرامج
// // دالة تحتوي على ثلاث خصاىص المسار المراد التعامل معاه وعدد المستويات التي نرجع لها وامتداد الملف العادي
// require_once dirname(__DIR__) . "/auth.php";
// // وظيفتها تحويل قيم بي اتش بي الى جيسون
// function sendjson(array $data, int $status = 200): void
// {
//     // data المتغير الذي نريد تحويله
//     // status : متغير يحتوي على قيمة ارسال طلب افتراضية قابل للتعديل عند استدعاء الداله
//     $json = json_encode(
//         $data,
//         //خوارزمية اظهار المحارف دون تغييرها
//         // اطلاق ملتقط الاخطاء عند وجود خطاء
//         JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR
//     );
//     // تعليمة تحديد رمز الاستجابة
//     http_response_code($status);
//     // ترويسة تخبر الطرف الاخر بنوع المحتوى المرسل اليه
//     header("Content-Type: application/json; charset=UTF-8");
//     echo $json;
//     exit();
// }
// if (!isset($_SESSION["user_id"])) {
//     sendjson([
//         "success" => false,
//         "message" => "Authentication requset"
//     ], 401);
// }
// if ($_SERVER["REQUEST_METHOD"] !== "GET") {
//     header("Allow: GET");
//     sendjson([
//         "success" => false,
//         "message" => "Method not Allowed"
//     ], 405);
// }
// try {
//     require dirname(__DIR__) . "/db.php";
//     $sql = "
//     SELECT s.StudentID,s.StudentNumber,s.FullName,s.Email,d.DepartmentName
//     FROM dbo.Students AS s
//     INNER JOIN dbo.Departments AS d
//     ON s.DepartmentID=d.DepartmentID
//     ORDER BY s.StudentID ASC";
//     // echo "<pre>";
//     // echo $sql;
//     // echo "</pre>";
//     // exit();
//     $stmt = $conn->prepare($sql);
//     $stmt->execute();
//     $student = $stmt->fetchAll(PDO::FETCH_ASSOC);
//     sendjson([
//         "success" => true,
//         "count" => count($student),
//         "data" => $student
//     ]);
//     // معالجة اكثر من نوع من الاخطاء 
//     // PDOEX:تعالج الاخطاء الخاصة بكاىن الاتصال
//     //jsonEX:تعالج الاخطاء التي تتعلق بتحويل جيسون

// } catch (PDOException | JsonException $e) {
//     error_log($e->getMessage());
//     sendjson([
//         "success" => false,
//         "message" => $e->getMessage(),
//         "line" => $e->getLine()
//     ], 500);
// }
