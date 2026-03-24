<?php
session_start();

// Бүх session-уудыг устгана
session_destroy();

// Нэвтрэх хуудас руу буцна
header('Location: register.php');
exit();
?>