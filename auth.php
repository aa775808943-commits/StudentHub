<?php

// ملف الحماية المركزي
// لكي نستطيع الوصول لمتغيرات تسجيل الدخول لازم نبدا او نستعيد الجلسة بهذي الدالة
if (session_status() !== PHP_SESSION_ACTIVE) {

    if (!session_start([
        "use_strict_mode" => 1,
        "cookie_httponly" => 1,
        "cookie_samesite" => "Lax",
        "cookie_secure" => 0
    ])) {
        http_response_code(500);
        exit("error session");
    }

}

header("Cache-Control: no-store");

// دالة منع التخزين الموقت
header("Cache-Control:no-store");
function requstLogin(): void
{
    if (!isset($_SESSION["user_id"])) {
        header("Location:login.html");
        exit;
    }
}
function requstAdmin(PDO $conn): void
{
    // PDO الدالة تستقبل كاىن من نوع لانها تحتاج للاتصال بقاعدة البيانات
    requstLogin();
    $sql = "SELECT Role FROM dbo.Users WHERE UserID=?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$_SESSION["user_id"]]);
    $role = $stmt->fetchColumn();
    if ($role !== "Admin") {
        http_response_code(403);
        exit("Accsses drined");
    }
}
