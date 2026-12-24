<?php
require __DIR__ . "/auth.php";
requstLogin();
$_SESSION["csrf_token"] ??= bin2hex(random_bytes(32));
try {
    require __DIR__ . "/db.php";
    $sql = "SELECT s.StudentID,
    s.StudentNumber,
    s.FullName,
    s.Email,
    d.DepartmentName
    FROM dbo.Students AS s INNER JOIN dbo.Departments AS d 
    ON s.DepartmentID=d.DepartmentID
    ORDER BY s.StudentID ASC";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    $student = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log($e->getMessage());
    http_response_code(500);
    exit(("failed to load student"));
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student-Studenthub</title>
</head>

<body>
    <h1>Steudent list</h1>
    <a href="./dashboard.php">Back to black</a>
    <p> total Student:
        <?php echo count($student); ?>
    </p>
    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>ID</th>
                <th>Student Number</th>
                <th>Full Name</th>
                <th>Email</th>
                <th>Department</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($student)) { ?>
                <tr>
                    <td colspan="6">NO Student FOUND</td>
                </tr>
            <?php } else { ?>
                <?php foreach ($student as $s) { ?>
                    <tr>
                        <td>
                            <?php echo (int) $s["StudentID"]; ?>
                        </td>
                        <td>
                            <?php echo htmlspecialchars($s["StudentNumber"], ENT_QUOTES, "UTF-8"); ?>
                        </td>
                        <td>
                            <?php echo htmlspecialchars($s["FullName"], ENT_QUOTES, "UTF-8"); ?>
                        </td>
                        <td>
                            <?php echo htmlspecialchars($s["Email"], ENT_QUOTES, "UTF-8"); ?>
                        </td>
                        <td>
                            <?php echo htmlspecialchars($s["DepartmentName"], ENT_QUOTES, "UTF-8"); ?>
                        <td>
                            <?php if (($_SESSION["role"] ?? "") === "Admin") { ?>
                        <td>

                            <?php if (($_SESSION["role"] ?? "") === "Admin") { ?>

                                <a href="edit_student.php?id=<?php echo (int)$s["StudentID"]; ?>">
                                    Edit
                                </a>

                                <form action="delete_student.php" method="POST"
                                    onsubmit="return confirm('Are you sure you want to delete this student?');">

                                    <input type="hidden" name="id"
                                        value="<?php echo (int)$s["StudentID"]; ?>">

                                    <input type="hidden" name="csrf_token"
                                        value="<?php echo htmlspecialchars($_SESSION["csrf_token"], ENT_QUOTES, "UTF-8"); ?>">

                                    <button type="submit">Delete</button>

                                </form>

                            <?php } ?>

                        </td>
                        <!-- <a href="edit_student.php?id=<?php echo (int)$s["StudentID"]; ?>">
                                    Edit -->
                        </a>

                    <?php } ?>
                    </td>
                    </td>
                    </tr>
                <?php }  ?>
            <?php } ?>
        </tbody>
    </table>

</body>

</html>