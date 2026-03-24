<?php
$con = mysqli_connect('127.0.0.1', 'root', 'mysql', 'library');
if (!$con) {
    die("Холболт амжилтгүй: " . mysqli_connect_error());
}
mysqli_set_charset($con, "utf8");

if (isset($_GET['stid'])) {
    $user_id = $_GET['stid'];
    $sql = "DELETE FROM student WHERE stid='$user_id'";
    $result = $con->query($sql);

    if ($result == TRUE) {
        echo "✅ Амжилттай устгагдлаа!";
    } else {
        echo "❌ Алдаа: " . $sql . "<br>" . $con->error;
    }
}

header("Location: index.php");
exit();
?>