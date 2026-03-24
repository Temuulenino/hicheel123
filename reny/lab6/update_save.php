<?php
$con = mysqli_connect('127.0.0.1', 'root', 'mysql', 'library');
if (!$con) {
    die("Холболт амжилтгүй: " . mysqli_connect_error());
}
mysqli_set_charset($con, "utf8");

if (isset($_POST['update'])) {
    $stid     = $_POST['stid'];
    $stcode   = $_POST['stcode'];
    $stlast   = $_POST['stlast'];
    $stname   = $_POST['stname'];
    $stregdug = $_POST['stregdug'];
    $stemail  = $_POST['stemail'];
    $stpro    = $_POST['stpro'];

    $sql = "UPDATE student SET 
        stcode='$stcode',
        stlast='$stlast',
        stname='$stname',
        stregdug='$stregdug',
        stemail='$stemail',
        stpro='$stpro'
        WHERE stid='$stid'";

    $result = mysqli_query($con, $sql);

    if ($result) {
        header("Location: index.php");
        exit();
    } else {
        echo "❌ Алдаа: " . mysqli_error($con);
    }
}
?>
