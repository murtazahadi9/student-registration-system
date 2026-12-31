
<?php

include "db.php";

$sql = "SELECT * FROM students ORDER BY id DESC";

$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Registered Students</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

<div class="table-container">

    <h1>Registered Students</h1>

    <?php if (isset($_GET["success"])): ?>

        <p class="success">
            Student registered successfully!
        </p>

    <?php endif; ?>

    <a href="index.php" class="back-link">
        + Register New Student
    </a>

    <div class="table-wrapper">

        <table>

            <thead>

                <tr>
                    <th>ID</th>
                    <th>Full Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Gender</th>
                    <th>Department</th>
                </tr>

            </thead>

            <tbody>

                <?php if (mysqli_num_rows($result) > 0): ?>

                    <?php while ($row = mysqli_fetch_assoc($result)): ?>

                        <tr>

                            <td>
                                <?= htmlspecialchars($row["id"]) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($row["full_name"]) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($row["email"]) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($row["phone"]) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($row["gender"]) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($row["department"]) ?>
                            </td>

                        </tr>

                    <?php endwhile; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="6">
                            No students registered yet.
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>

</body>
</html>

<?php

mysqli_close($conn);

?>
