<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    exit("Invaled Reuguest");
}
$fullname = $_POST["fullname"] ?? "";
$email = $_POST["email"] ?? "";
$password = $_POST["password"] ?? "";
if (
    !is_string($fullname)
    || !is_string($email)
    || !is_string($password)
) {
    exit("ERORR");
}
$fullname = trim($fullname);
$email = trim($email);

if ($fullname === "" || $email === "" || $password === "") {
    exit("All filed are rquest");
}
if (mb_strlen($fullname, "UTF-8") > 100) {
    exit("Name is to big");
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 250) {
    exit("invaild email addrss");
}
if (mb_strlen($password, "UTF-8") < 12 || strlen($password) > 72 || str_contains($password, "\0")) {
    exit("the peassword nmnm");
}
$passwordHash = password_hash($password, PASSWORD_DEFAULT);
password_verify($password, $passwordHash);
try {
    require __DIR__ . "/db.php";

    $sql = "INSERT INTO dbo.Users(FullName,Email,PasswordHash)VALUES(?,?,?)";
    $stmt = $conn->prepare($sql);
    $stmt->execute([
        $fullname,
        $email,
        $passwordHash
    ]);
    echo "Acount Crated succssfaly";
} catch (PDOException $e) {
    $errorCode = $e->errorinfo[1] ?? 0;
    if (in_array((int)$errorCode, [2601, 2627], true)) {
        echo "Email alrady regust";
    } else {
        error_log($e->getMessage());
        echo "requst filaed";
    }
}
