<?php
// استقبال البيانات من صفحة html
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    exit("invaied way");
}
$email = $_POST["Email"] ?? "";
$password = $_POST["password"] ?? "";

//التحقق من سلامة البيانات
if (!is_string($email) || !is_string($password)) {
    exit("its not string bro");
}
//دالة تقص المسافات من البريد
$email = trim($email);
if ($email === "" || $password === "") {
    exit("cannot input null values");
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 255) {
    exit("invaled Email");
}
if (strlen($password) > 72 || str_contains($password, "\0")) {
    exit("invailed Email or Password");
}
try {
    require __DIR__ . "/db.php";
    $sql = "SELECT UserID,FullName,Email,PasswordHash,Role
    FROM dbo.Users 
    WHERE Email=?";
    //ناخذ الاستعلام لداخل الدالة عشان ستنفذ
    $stmt = $conn->prepare($sql);
    // دالة الاضافة بتدخل البريد الي بتستقبله من الصفحة الداخل الاستعلام الي فيه علامة استفهام
    $stmt->execute([$email]);
    // دالة ترجع الصف الي فيه ال ايميل كامل
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    // شرط تحقق في حال ماكان في ايميل ولا باسورد
    // if($user===false){
    //     exit("invalid Email or password");
    // }
    password_verify($password, $user["PasswordHash"]);
    if ($user === false || !password_verify($password, $user["PasswordHash"])) {
        exit("invalid Email or password");
    }
    // دالة بدى جلسة مع بعض القيود والاعدادات
    if (!session_start([
        "use_strict_mode" => 1,
        "cookie_httponly" => 1,
        "cookie_samesite" => "lax",
        "cookie_secure" => 0
    ])) {
        http_response_code(500);
        exit("error session");
    }
    // دالة تجديد معرفة الجلسة
    if (!session_regenerate_id(true)) {
        http_response_code(500);
        exit("error session");
    }
    $_SESSION["user_id"] = (int)$user["UserID"];
    $_SESSION["fullname"] = $user["FullName"];
    $_SESSION["role"] = $user["Role"];
    header("Location:dashboard.php", true, 303);
    exit;
} catch (PDOException $e) {
    error_log($e->getMessage());
    http_response_code(500);
    echo ("login faiald");
}
