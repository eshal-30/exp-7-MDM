<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
?>

<h2>Welcome <?php echo $_SESSION['username']; ?></h2>

<?php
if (isset($_COOKIE['user'])) {
    echo "Cookie Value: " . $_COOKIE['user'];
}
?>

<br><br>
<a href="logout.php">Logout</a>