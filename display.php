
<?php
session_start();
include 'db.php';

if (!isset($_SESSION['matric'])) {
    header("Location: login.php");
    exit();
}

$sql = "SELECT matric, name, role FROM users";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>Display Users</title>
</head>
<body>

<h2>Registered Users</h2>

<p>
    Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?>!
</p>


<table border="1" cellpadding="8">
    <tr>
        <th>Matric Number</th>
        <th>Name</th>
        <th>Access Level</th>
        <th>Action</th>
    </tr>

    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
    <tr>
        <td><?php echo htmlspecialchars($row['matric']); ?></td>
        <td><?php echo htmlspecialchars($row['name']); ?></td>
        <td><?php echo htmlspecialchars($row['role']); ?></td>

        <td>
            <a href="update.php?matric=<?php echo urlencode($row['matric']); ?>">Update</a>

            |

            <a href="delete.php?matric=<?php echo urlencode($row['matric']); ?>"
               onclick="return confirm('Are you sure you want to delete this user?');">
                Delete
            </a>
        </td>
    </tr>
    <?php } ?>
</table>

