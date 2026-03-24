<?php
// MySQL холболт
$con = mysqli_connect('127.0.0.1', 'root', 'mysql', 'library');
if (!$con) {
    die("Холболт амжилтгүй: " . mysqli_connect_error());
}
mysqli_set_charset($con, "utf8");

// Өгөгдөл оруулах
if (isset($_POST["insert"])) {
    $stcode   = $_POST["stcode"];
    $stlast   = $_POST["stlast"];
    $stname   = $_POST["stname"];
    $stregdug = $_POST["stregdug"];
    $stemail  = $_POST["stemail"];
    $stpro    = $_POST["stpro"];

    $query = mysqli_query($con, "INSERT INTO student 
        (stcode, stlast, stname, stregdug, stemail, stpro, ognoo) 
        VALUES 
        ('$stcode', '$stlast', '$stname', '$stregdug', '$stemail', '$stpro', NOW())");

    if (!$query) {
        die("Алдаа: " . mysqli_error($con));
    } else {
        echo "<p style='color:green;'>✅ Өгөгдөл амжилттай нэмэгдлээ!</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="mn">
<head>
    <meta charset="UTF-8">
    <title>Оюутны бүртгэл</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ccc; padding: 8px 12px; text-align: left; }
        th { background-color: #4CAF50; color: white; }
        tr:nth-child(even) { background-color: #f2f2f2; }
        input[type=text], input[type=email] { padding: 5px; width: 200px; }
        input[type=submit] { padding: 6px 16px; background: #4CAF50; 
                             color: white; border: none; cursor: pointer; }
        .edit_btn { color: blue; margin-right: 8px; }
        .del_btn  { color: red; }
    </style>
</head>
<body>

<h2>📋 Оюутны бүртгэлийн систем</h2>

<!-- ОРУУЛАХ ФОРМ -->
<h3>Шинэ оюутан нэмэх</h3>
<table style="width:auto;">
    <form action="index.php" method="post">
        <tr>
            <td>Оюутны код:</td>
            <td><input type="text" name="stcode" required></td>
        </tr>
        <tr>
            <td>Оюутны овог:</td>
            <td><input type="text" name="stlast" required></td>
        </tr>
        <tr>
            <td>Оюутны нэр:</td>
            <td><input type="text" name="stname" required></td>
        </tr>
        <tr>
            <td>Регистр:</td>
            <td><input type="text" name="stregdug" required></td>
        </tr>
        <tr>
            <td>E-mail:</td>
            <td><input type="email" name="stemail" required></td>
        </tr>
        <tr>
            <td>Мэргэжлийн нэр:</td>
            <td><input type="text" name="stpro" required></td>
        </tr>
        <tr>
            <td colspan="2">
                <input type="submit" name="insert" value="Бүртгэх">
            </td>
        </tr>
    </form>
</table>

<br><hr>

<!-- ЖАГСААЛТ ХАРУУЛАХ -->
<h3>📊 Оюутнуудын жагсаалт</h3>
<table>
    <thead>
        <tr>
            <th>#</th>
            <th>Оюутны код</th>
            <th>Овог</th>
            <th>Нэр</th>
            <th>Регистр</th>
            <th>E-mail</th>
            <th>Мэргэжил</th>
            <th>Огноо</th>
            <th>Үйлдэл</th>
        </tr>
    </thead>
    <tbody>
    <?php
    $results = mysqli_query($con, "SELECT * FROM student");
    $i = 1;
    while ($row = mysqli_fetch_array($results)) {
    ?>
        <tr>
            <td><?php echo $i++; ?></td>
            <td><?php echo $row['stcode']; ?></td>
            <td><?php echo $row['stlast']; ?></td>
            <td><?php echo $row['stname']; ?></td>
            <td><?php echo $row['stregdug']; ?></td>
            <td><?php echo $row['stemail']; ?></td>
            <td><?php echo $row['stpro']; ?></td>
            <td><?php echo $row['ognoo']; ?></td>
            <td>
                <a href="update.php?stid=<?php echo $row['stid']; ?>" class="edit_btn">✏️ Засах</a>
                <a href="delete.php?stid=<?php echo $row['stid']; ?>" class="del_btn"
                   onclick="return confirm('Устгах уу?')">🗑️ Устгах</a>
            </td>
        </tr>
    <?php } ?>
    </tbody>
</table>

</body>
</html>