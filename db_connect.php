<?php
// กำหนดตัวแปรสำหรับเชื่อมต่อฐานข้อมูล
$servername = "localhost"; // ชื่อเซิร์ฟเวอร์ฐานข้อมูล
$username = "root";       // ชื่อผู้ใช้ฐานข้อมูล
$password = "";           // รหัสผ่านฐานข้อมูล (ถ้าไม่มี ให้เป็น "")
$dbname = "db_tb";        // ชื่อฐานข้อมูลของคุณ (อ้างอิงจากไฟล์ db_tb.sql)

// สร้างการเชื่อมต่อ
$conn = new mysqli($servername, $username, $password, $dbname);


if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8");

?>