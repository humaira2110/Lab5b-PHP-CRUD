
<?php
include 'db.php';

$message = "";

if (isset($_POST['submit'])) {

    $matric = $_POST['matric'];
    $name = $_POST['name'];
    $password = $_POST['password'];
    $role = $_POST['role'];

    $check = mysqli_prepare($conn, "SELECT matric FROM users WHERE matric = ?");
    mysqli_stmt_bind_param($check, "s", $matric);
    mysqli_stmt_execute($check);
    mysqli_stmt_store_result($check);

    if (mysqli_stmt_num_rows($check) > 0) {

        $message = "Matric number already registered!";

    } else {

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO users (matric, name, password, role)
                VALUES (?, ?, ?, ?)";

        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            "ssss",
            $matric,
            $name,
            $hashedPassword,
            $role
        );

        if (mysqli_stmt_execute($stmt)) {
            $message = "Registration successful!";
        } else {
            $message = "Registration failed!";
        }

        mysqli_stmt_close($stmt);
    }

    mysqli_stmt_close($check);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
    <title>Registration Page</title>
</head>
<body>

    <h2>Registration</h2>

    <form method="POST" action="">

        <label>Matric:</label>
        <input type="text" name="matric" maxlength="10" required>
        <br><br>

        <label>Name:</label>
        <input type="text" name="name" maxlength="100" required>
        <br><br>

        <label>Password:</label>
        <input type="password" name="password" required>
        <br><br>

        <label>Role:</label>
        <select name="role" required>
            <option value="">Please select</option>
            <option value="student">student</option>
            <option value="lecturer">lecturer</option>
        </select>
        <br><br>

        <input type="submit" name="submit" value="Submit">

    </form>

    <p><?php echo htmlspecialchars($message); ?></p>

</body>
</html>
