
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Student Registration</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

    <h1>Student Registration</h1>

    <p class="subtitle">Please fill in your information</p>

    <form action="register.php" method="POST">

        <label>Full Name</label>
        <input
            type="text"
            name="full_name"
            placeholder="Enter full name"
            required
        >

        <label>Email Address</label>
        <input
            type="email"
            name="email"
            placeholder="Enter email address"
            required
        >

        <label>Phone Number</label>
        <input
            type="text"
            name="phone"
            placeholder="Enter phone number"
        >

        <label>Gender</label>
        <select name="gender" required>
            <option value="">Select Gender</option>
            <option value="Male">Male</option>
            <option value="Female">Female</option>
        </select>

        <label>Department</label>
        <select name="department" required>
            <option value="">Select Department</option>
            <option value="Computer Science">Computer Science</option>
            <option value="Software Engineering">Software Engineering</option>
            <option value="Economics">Economics</option>
            <option value="Law">Law</option>
            <option value="Engineering">Engineering</option>
        </select>

        <button type="submit" name="register">
            Register Student
        </button>

    </form>

    <a href="students.php">
        View Registered Students
    </a>

</div>

</body>
</html>
