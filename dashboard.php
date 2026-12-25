<?php
session_start([
    "use_strict_mode" => 1,
    "cookie_httponly" => 1,
    "cookie_samesite" => "lax",
    "cookie_secure" => 0
]);
require __DIR__ . "/auth.php";
requstLogin();
// if (!isset($_SESSION["user_id"])) {
//     // موقع الجلسة الحالية
//     header("Location:login.html");
//     exit;
// }
//ندخل بيانات الجلسة داخل متغيرات بهذي الصفحة عشان نقدر نطبعهم ونتعامل معاهم
$userid = $_SESSION["user_id"];
$fullname = $_SESSION["fullname"];
$role = $_SESSION["role"];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#5b5ce2">
    <title>Dashboard | StudentHub</title>
    <link rel="stylesheet" href="./assets/style.css">
</head>

<body>
    <h1>Studentdb Dashboard</h1>
    <h2>
        welcome
        <?php echo htmlspecialchars($fullname, ENT_QUOTES, "UTF-8"); ?>
    </h2>
    <p>
        UserID:
        <?php echo (int)$userid; ?>
    </p>
    <p>
        Role:
        <?php echo htmlspecialchars($role, ENT_QUOTES, "UTF-8"); ?>
    </p>
    <?php if ($role === "Admin") { ?>
        <a href="./admin.php">Admin Panel</a>
    <?php } ?>
    <form action="logout.php" method="POST">
        <button type="submit"> login out</button>
    </form>
    <script src="./assets/app.js" defer></script>
</body>

</html>