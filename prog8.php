<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>ข้อ 8: นับจำนวน Order ของแต่ละ Customer</title>
    <style>
        body { font-family: Tahoma, sans-serif; }
        h2 { text-align: center; }
        table { width: 70%; border-collapse: collapse; margin: 20px auto; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; text-align: center; }
        .center { text-align: center; }
        .right { text-align: right; }
    </style>
</head>
<body>

<?php

include 'db_connect.php'; 

echo "<h2>ข้อ 8: สรุปจำนวนคำสั่งซื้อ (Orders) ของลูกค้าแต่ละราย</h2>";

$sql = "SELECT 
            C.CustomerName, 
            COUNT(O.OrderID) AS TotalOrders
        FROM 
            customers C
        INNER JOIN 
            orders O ON C.CustomerID = O.CustomerID
        GROUP BY
            C.CustomerName
        ORDER BY
            TotalOrders DESC, C.CustomerName ASC"; 
            
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<table>";
    echo "<tr>
            <th>ลำดับที่</th>
            <th>CustomerName (ชื่อลูกค้า)</th>
            <th>TotalOrders (จำนวนคำสั่งซื้อ)</th>
          </tr>";

    $i = 1;
    
    while($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td class='center'>" . $i++ . "</td>";
        echo "<td>" . $row["CustomerName"] . "</td>";
        echo "<td class='center'>" . $row["TotalOrders"] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
    echo "<p class='center'>จำนวนลูกค้ารายการที่พบ: " . $result->num_rows . " ราย</p>";
} else {
    echo "<p class='center'>0 results - ไม่พบข้อมูลคำสั่งซื้อ กรุณาตรวจสอบว่ามีข้อมูลในตาราง Customers และ Orders แล้วหรือไม่</p>";
}

$conn->close();
?>

<hr>
<p class='center'><a href="main.html">กลับหน้าหลัก (main.html)</a></p>

</body>
</html>