<?php
if (!session_start([
    "use_strict_mode" => 1,
    "cookie_httponly" => 1,
    "cookie_samesite" => "lax",
    "cookie_secure" => 0
])) {
    http_response_code(500);
    exit("error session");
}
// دالة لمنع التخزين الموقت
header("Cache-control:no-store");
require __DIR__ . "/auth.php";
requstLogin();
// if (!isset($_SESSION["user_id"])) {
//     // نفس الدالة تستخدم لارسال الترويسات
//     header("Location:login.html");
//     exit;
// }
try {
    require __DIR__ . "/db.php";
    requstAdmin($conn);
    // $sql = "SELECT Role FROM dbo.Users WHERE UserID=?";
    // $stmt = $conn->prepare($sql);
    // $stmt->execute([
    //     $_SESSION["user_id"]
    // ]);
    // // دالة تسترجع قيمة عمود واحد من الصف التالي في نتاىج الاستعلام
    // $role = $stmt->fetchColumn();
    // if ($role !== "Admin") {
    //     http_response_code(403);
    //     exit("Access denied");
    // }
} catch (PDOException $e) {
    error_log($e->getMessage());
    http_response_code(500);
    exit("Server error");
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#5b5ce2">
    <title>Admin | StudentHub</title>
    <link rel="stylesheet" href="./assets/style.css">
</head>

<body>
    <h2>StudentHub</h2>
    <h1>Welcome Admin</h1>
    <p>you have admin privileges</p>
    <a href="./dashboard.php">Back to black</a>
    <form action="./logout.php" method="POST">
        <button type="submit">logout</button>
    </form>
    <script src="./assets/app.js" defer></script>
</body>

</html>