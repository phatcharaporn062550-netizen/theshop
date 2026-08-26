<?php
//start session
session_start();
//ยกเลิกการใช้ Session
unset($_SESSION["shopping_cart"]);
//redirect ไปที่หน้า index
header('location:index.php');
die();
