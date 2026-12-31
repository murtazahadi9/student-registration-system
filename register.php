
<?php

include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $full_name = trim($_POST["full_name"]);
    $email = trim($_POST["email"]);
    $phone = trim($_POST["phone"]);
    $gender = $_POST["gender"];
    $department = $_POST["department"];

    if (
        $full_name == "" ||
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        !in_array($gender, ["Male", "Female"], true) ||
        !in_array($department, [
            "Computer Science",
            "Software Engineering",
            "Economics",
            "Law",
            "Engineering"
        ], true)
    ) {
        die("Please enter valid student information.");
    }

    $sql = "INSERT INTO students
            (full_name, email, phone, gender, department)
            VALUES (?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "sssss",
        $full_name,
        $email,
        $phone,
        $gender,
        $department
    );

    if (mysqli_stmt_execute($stmt)) {

        header("Location: students.php?success=1");
        exit();

    } else {

        echo "Registration failed: " .
             htmlspecialchars(mysqli_stmt_error($stmt));

    }

    mysqli_stmt_close($stmt);

} else {

    header("Location: index.php");
    exit();

}

mysqli_close($conn);

?>
