<?php
require_once __DIR__."/auth.php";
requstLogin();
try{
    require __DIR__."/db.php";

    requstAdmin($conn);
    // دالة تسترجع قيمة عمود واحد من الصف التالي في نتاىج الاستعلام
    $id=filter_var($_GET["id"]??null, FILTER_VALIDATE_INT, [
        "options"=>[
            "min_range"=>1,
            "max_range"=>223113445
            ]
        ]
    );

    if($id===false){
        http_response_code(400);
        exit("invalid id");
    }
    $sql="SELECT StudentID,StudentNumber,FullName,Email,DepartmentID FROM dbo.Students WHERE StudentID=?";
    $stmt=$conn->prepare($sql);
    $stmt->execute([$id]);
    $student=$stmt->fetch(PDO::FETCH_ASSOC);
    if($student===false){
        http_response_code(404);
        exit("Student not found");
    }
    $stmt->closeCursor();
    $sql="SELECT DepartmentID,DepartmentName FROM dbo.Departments ORDER BY DepartmentName ASC";
    $stmt=$conn->prepare($sql);
    $stmt->execute();
    $departments=$stmt->fetchAll(PDO::FETCH_ASSOC);
    //دالة تولد رقم عشوائي من 32 بايت وتحويله الى نص ست عشري
    $_SESSION["csrf_token"]=bin2hex(random_bytes(32));
} catch(PDOException $e){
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
    <title>Edit Student | StudentHub</title>
    <link rel="stylesheet" href="./assets/style.css">
</head>
<body>
    <h1>Edit Student</h1>
    <form action="update_student.php" method="post">
        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION["csrf_token"], ENT_QUOTES, "UTF-8"); ?>">
        <input type="hidden" name="id" value="<?php echo (int)$student["StudentID"]; ?>">
        <label for="StudentNumber">Student Number:</label>
        <input type="text" id="StudentNumber" name="student_number" value="<?php echo htmlspecialchars($student["StudentNumber"], ENT_QUOTES, "UTF-8"); ?>" required><br><br>
        
        <label for="FullName">Full Name:</label>
        <input type="text" id="FullName" name="fullname" value="<?php echo htmlspecialchars($student["FullName"], ENT_QUOTES, "UTF-8"); ?>" required><br><br>
        
        <label for="Email">Email:</label>
        <input type="email" id="Email" name="email" value="<?php echo htmlspecialchars($student["Email"], ENT_QUOTES, "UTF-8"); ?>" required><br><br>
        
        <label for="DepartmentID">Department:</label>
        <select id="DepartmentID" name="department_id" required>
            <?php foreach ($departments as $department): ?>
                <option value="<?php echo (int)$department["DepartmentID"]; ?>" <?php if ($department["DepartmentID"] == $student["DepartmentID"]) echo 'selected'; ?>>
                    <?php echo htmlspecialchars($department["DepartmentName"], ENT_QUOTES, "UTF-8"); ?>
                </option>
            <?php endforeach; ?>
        </select><br><br>
        
        <button type="submit">Update Student</button>
    </form>
    <a href="/students.php">Back to Students</a>
    <script src="./assets/app.js" defer></script>
</body>
</html>
