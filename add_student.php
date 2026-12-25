<?php

require_once __DIR__ . "/auth.php";

requstLogin();

try {

    require __DIR__ . "/db.php";

    requstAdmin($conn);

    $sql = "SELECT DepartmentID, DepartmentName
            FROM dbo.Departments
            ORDER BY DepartmentName ASC";

    $stmt = $conn->prepare($sql);

    $stmt->execute();

    $departments = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $_SESSION["csrf_token"] ??= bin2hex(random_bytes(32));

} catch (PDOException $e) {

    error_log($e->getMessage());

    http_response_code(500);

    exit("Failed to load departments");
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#5b5ce2">
    <title>Add Student | StudentHub</title>
    <link rel="stylesheet" href="./assets/style.css">
</head>

<body>

    <h1>Add New Student</h1>

    <form action="create_student.php" method="POST">

        <input type="hidden" name="csrf_token"
            value="<?php echo htmlspecialchars($_SESSION["csrf_token"], ENT_QUOTES, "UTF-8"); ?>">

        <label>Student Number</label>

        <input type="text" name="student_number"
            maxlength="30" required>

        <br><br>

        <label>Full Name</label>

        <input type="text" name="fullname"
            maxlength="100" required>

        <br><br>

        <label>Email</label>

        <input type="email" name="email"
            maxlength="250" required>

        <br><br>

        <label>Department</label>

        <select name="department_id" required>

            <option value="">Select Department</option>

            <?php foreach ($departments as $department) { ?>

                <option value="<?php echo (int)$department["DepartmentID"]; ?>">

                    <?php echo htmlspecialchars($department["DepartmentName"], ENT_QUOTES, "UTF-8"); ?>

                </option>

            <?php } ?>

        </select>

        <br><br>

        <button type="submit">Add Student</button>

    </form>

    <br>

    <a href="students.php">Back to Students</a>
    <script src="./assets/app.js" defer></script>
</body>

</html>