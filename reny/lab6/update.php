<?php
$con = mysqli_connect('127.0.0.1', 'root', 'mysql', 'library');
if (!$con) {
    die("Холболт амжилтгүй: " . mysqli_connect_error());
}
mysqli_set_charset($con, "utf8");

$stid = $_GET['stid'];
$result = mysqli_query($con, "SELECT * FROM student WHERE stid='$stid'");
$row = mysqli_fetch_array($result);
?>

<!DOCTYPE html>
<html lang="mn">
<head>
    <meta charset="UTF-8">
    <title>Өгөгдөл засах</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; }
        table { border-collapse: collapse; }
        td { padding: 8px 12px; }
        input[type=text], input[type=email] { padding: 5px; width: 200px; }
        input[type=submit] { padding: 6px 16px; background: #2196F3;
                             color: white; border: none; cursor: pointer; }
    </style>
</head>
<body>

<h2>✏️ Оюутны мэдээлэл засах</h2>

<table>
    <form action="update_save.php" method="post">
        <input type="hidden" name="stid" value="<?php echo $row['stid']; ?>">
        <tr>
            <td>Оюутны код:</td>
            <td><input type="text" name="stcode" value="<?php echo $row['stcode']; ?>" required></td>
        </tr>
        <tr>
            <td>Оюутны овог:</td>
            <td><input type="text" name="stlast" value="<?php echo $row['stlast']; ?>" required></td>
        </tr>
        <tr>
            <td>Оюутны нэр:</td>
            <td><input type="text" name="stname" value="<?php echo $row['stname']; ?>" required></td>
        </tr>
        <tr>
            <td>Регистр:</td>
            <td><input type="text" name="stregdug" value="<?php echo $row['stregdug']; ?>" required></td>
        </tr>
        <tr>
            <td>E-mail:</td>
            <td><input type="email" name="stemail" value="<?php echo $row['stemail']; ?>" required></td>
        </tr>
        <tr>
            <td>Мэргэжлийн нэр:</td>
            <td><input type="text" name="stpro" value="<?php echo $row['stpro']; ?>" required></td>
        </tr>
        <tr>
            <td colspan="2">
                <input type="submit" name="update" value="Хадгалах">
                <a href="index.php" style="margin-left:10px;">← Буцах</a>
            </td>
        </tr>
    </form>
</table>

</body>
</html>