
<?php
session_start();
include 'db.php';

if (!isset($_SESSION['matric'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['matric'])) {
    header("Location: display.php");
    exit();
}

$oldMatric = $_GET['matric'];

$sql = "SELECT * FROM users WHERE matric = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "s", $oldMatric);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);

if (!$user) {
    die("User not found!");
}

$error = "";

if (isset($_POST['update'])) {

    $matric = $_POST['matric'];
    $name = $_POST['name'];
    $role = $_POST['role'];

    $sql = "UPDATE users
            SET matric = ?, name = ?, role = ?
            WHERE matric = ?";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt, "ssss",
        $matric, $name, $role, $oldMatric
    );

    if (mysqli_stmt_execute($stmt)) {

        if ($_SESSION['matric'] == $oldMatric) {
            $_SESSION['matric'] = $matric;
        }

        header("Location: display.php");
        exit();

    } else {
        $error = "Update failed. Please check the matric number.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update User</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Update User</h2>

<p style="color:red;">
    <?php echo htmlspecialchars($error); ?>
</p>

<form method="POST">

    <label>Matric:</label>
    <input type="text" name="matric"
        value="<?php echo htmlspecialchars($user['matric']); ?>"
        required>

    <label>Name:</label>
    <input type="text" name="name"
        value="<?php echo htmlspecialchars($user['name']); ?>"
        required>

    <label>Access Level:</label>
    <input type="text" name="role"
        value="<?php echo htmlspecialchars($user['role']); ?>"
        required>

    <button type="submit" name="update">Update</button>

    <a href="display.php">Cancel</a>

</form>

</body>
</html>
