<?php
session_start();

// Session тодорхойлогдоогүй бол нэвтрэх хуудас руу буцна
if (!isset($_SESSION["email"])) {
    header("location: register.php");
    exit();
}

echo "Session created";
?>
<!DOCTYPE html>
<html lang="mn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Хэрэглэгчийн мэдээлэл</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Share+Tech+Mono&display=swap');

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            min-height: 100vh;
            background: #0d0d0d;
            background-image:
                repeating-linear-gradient(0deg, transparent, transparent 39px, rgba(0,255,180,0.04) 39px, rgba(0,255,180,0.04) 40px),
                repeating-linear-gradient(90deg, transparent, transparent 39px, rgba(0,255,180,0.04) 39px, rgba(0,255,180,0.04) 40px);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            font-family: 'Share Tech Mono', monospace;
            color: #ccc;
        }

        h2 {
            color: #00ff96;
            font-size: 13px;
            letter-spacing: 4px;
            margin-bottom: 24px;
            text-transform: uppercase;
        }

        table {
            border-collapse: collapse;
            min-width: 420px;
        }

        thead tr {
            background: rgba(0,255,150,0.12);
        }

        thead th {
            color: #00ff96;
            font-size: 11px;
            letter-spacing: 2px;
            padding: 10px 20px;
            text-align: left;
            border-bottom: 1px solid rgba(0,255,150,0.3);
        }

        tbody tr {
            border-bottom: 1px solid rgba(0,255,150,0.08);
            transition: background 0.15s;
        }

        tbody tr:hover {
            background: rgba(0,255,150,0.05);
        }

        /* Өнгөөр ялган харуулна */
        td.label {
            color: rgba(0,255,150,0.6);
            font-size: 11px;
            letter-spacing: 1px;
            padding: 10px 20px;
            width: 120px;
        }

        td.value {
            color: #e0ffe8;
            font-size: 13px;
            padding: 10px 20px;
        }

        .status-bar {
            margin-top: 28px;
            font-size: 11px;
            color: rgba(0,255,150,0.5);
            letter-spacing: 2px;
        }

        .logout-btn {
            margin-top: 16px;
            display: inline-block;
            padding: 8px 24px;
            border: 1px solid #ff4d6d;
            color: #ff4d6d;
            font-family: 'Share Tech Mono', monospace;
            font-size: 11px;
            letter-spacing: 2px;
            text-decoration: none;
            transition: background 0.2s, color 0.2s;
        }

        .logout-btn:hover {
            background: #ff4d6d;
            color: #0d0d0d;
        }
    </style>
</head>
<body>

<h2>// Нэвтэрсэн хэрэглэгч</h2>

<table>
    <thead>
        <tr>
            <th>ТАЛБАР</th>
            <th>УТГА</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td class="label">ОВОГ</td>
            <td class="value"><?= htmlspecialchars($_SESSION["lastname"] ?? "—") ?></td>
        </tr>
        <tr>
            <td class="label">НЭР</td>
            <td class="value"><?= htmlspecialchars($_SESSION["firstname"] ?? "—") ?></td>
        </tr>
        <tr>
            <td class="label">И-МЭЙЛ</td>
            <td class="value"><?= htmlspecialchars($_SESSION["email"]) ?></td>
        </tr>
        <tr>
            <td class="label">УТАС</td>
            <td class="value"><?= htmlspecialchars($_SESSION["phone"] ?? "—") ?></td>
        </tr>
    </tbody>
</table>

<div class="status-bar">● SESSION ACTIVE</div>
<a class="logout-btn" href="logout.php">ГАРАХ</a>

</body>
</html>