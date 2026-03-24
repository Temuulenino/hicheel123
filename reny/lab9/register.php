<?php
session_start();

// Session аль хэдийн үүссэн бол server.php руу шилжинэ
if (isset($_SESSION["email"])) {
    header("location: server.php");
    exit();
}

include("connect.php");

$error_msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email    = mysqli_real_escape_string($conn, $_POST["email"]);
    $password = mysqli_real_escape_string($conn, $_POST["password"]);

    $query = mysqli_query($conn, "SELECT * FROM login 
                                  WHERE email='$email' 
                                  AND password='$password'");
    $count = mysqli_num_rows($query);

    if ($count == 0) {
        $error_msg = "И-мэйл эсвэл нууц үг буруу байна!";
    } else {
        // Session үүсгэнэ
        $_SESSION["email"] = $email;

        $row = mysqli_fetch_assoc($query);
        $_SESSION["lastname"]  = $row["lastname"];
        $_SESSION["firstname"] = $row["firstname"];
        $_SESSION["phone"]     = $row["phone"];

        header("location: server.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="mn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Нэвтрэх</title>
    <style>
        /* ===== Үндсэн загвар ===== */
        @import url('https://fonts.googleapis.com/css2?family=Noto+Sans+Mongolian&family=Share+Tech+Mono&display=swap');

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #0d0d0d;
            background-image:
                repeating-linear-gradient(0deg, transparent, transparent 39px, rgba(0,255,180,0.04) 39px, rgba(0,255,180,0.04) 40px),
                repeating-linear-gradient(90deg, transparent, transparent 39px, rgba(0,255,180,0.04) 39px, rgba(0,255,180,0.04) 40px);
            font-family: 'Share Tech Mono', monospace;
            color: #ccc;
        }

        /* ===== Нэвтрэх цонх: 500x250px ===== */
        .login-box {
            width: 500px;
            height: 250px;
            background: rgba(10, 20, 15, 0.92);
            border: 1px solid rgba(0, 255, 150, 0.25);
            box-shadow:
                0 0 30px rgba(0,255,150,0.08),
                inset 0 0 60px rgba(0,255,150,0.03);
            display: flex;
            flex-direction: column;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        .login-box::before {
            content: "SESSION LOGIN";
            position: absolute;
            top: 10px;
            left: 16px;
            font-size: 10px;
            letter-spacing: 3px;
            color: rgba(0,255,150,0.4);
        }

        .login-box::after {
            content: "";
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 2px;
            background: linear-gradient(90deg, transparent, #00ff96, transparent);
            animation: scan 3s linear infinite;
        }

        @keyframes scan {
            0%   { transform: translateX(-100%); }
            100% { transform: translateX(100%); }
        }

        /* ===== Хүснэгт: padding 30px, gap 10px ===== */
        .login-table {
            width: 100%;
            padding: 30px;
            border-collapse: separate;
            border-spacing: 0 10px; /* мөр хоорондын зай 10px */
        }

        .login-table td {
            padding: 0 5px;          /* багана хоорондын зай 10px нийт */
            vertical-align: middle;
        }

        .login-table td:first-child {
            width: 90px;
            color: #00ff96;
            font-size: 12px;
            letter-spacing: 1px;
            text-align: right;
            white-space: nowrap;
        }

        /* ===== Textbox: 250x30px ===== */
        .login-table input[type="text"],
        .login-table input[type="password"] {
            width: 250px;
            height: 30px;
            background: rgba(0,255,150,0.05);
            border: 1px solid rgba(0,255,150,0.3);
            color: #e0ffe8;
            font-family: 'Share Tech Mono', monospace;
            font-size: 13px;
            padding: 0 10px;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .login-table input:focus {
            border-color: #00ff96;
            box-shadow: 0 0 8px rgba(0,255,150,0.3);
        }

        /* ===== Button: 80x30px ===== */
        .login-table input[type="submit"] {
            width: 80px;
            height: 30px;
            background: transparent;
            border: 1px solid #00ff96;
            color: #00ff96;
            font-family: 'Share Tech Mono', monospace;
            font-size: 12px;
            letter-spacing: 1px;
            cursor: pointer;
            transition: background 0.2s, color 0.2s;
        }

        .login-table input[type="submit"]:hover {
            background: #00ff96;
            color: #0d0d0d;
        }

        /* ===== Алдааны мэдээлэл ===== */
        .error-msg {
            color: #ff4d6d;
            font-size: 11px;
            letter-spacing: 1px;
            text-align: center;
            margin-top: -5px;
            padding: 0 30px 8px;
            animation: blink 1s step-start 3;
        }

        @keyframes blink {
            50% { opacity: 0; }
        }
    </style>
</head>
<body>

<div class="login-box">
    <form method="POST" action="">
        <table class="login-table">
            <tr>
                <td>И-МЭЙЛ:</td>
                <td>
                    <input type="text" name="email"
                           placeholder="user@example.com"
                           value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                </td>
            </tr>
            <tr>
                <td>НУУЦ ҮГ:</td>
                <td>
                    <input type="password" name="password" placeholder="••••••••">
                </td>
            </tr>
            <tr>
                <td></td>
                <td>
                    <input type="submit" value="НЭВТРЭХ">
                </td>
            </tr>
        </table>
    </form>

    <?php if ($error_msg): ?>
        <div class="error-msg">⚠ <?= htmlspecialchars($error_msg) ?></div>
    <?php endif; ?>
</div>

</body>
</html>