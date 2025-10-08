<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>ข้อ 1: รายการสินค้า 20 รายการแรก</title>
    <style>
        body { font-family: Tahoma, sans-serif; }
        h2 { text-align: center; }
        table { width: 90%; border-collapse: collapse; margin: 20px auto; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; text-align: center; }
        .center { text-align: center; }
        .right { text-align: right; }
    </style>
</head>
<body>

<?php
include 'db_connect.php';

echo "<h2>ข้อ 1: รายการสินค้า 20 รายการแรก</h2>";

$sql = "SELECT ProductID, ProductName, SupplierID, CategoryID, Unit, Price 
        FROM products 
        LIMIT 20";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<table>";
    echo "<tr>
            <th>ลำดับที่</th>
            <th>ProductID</th>
            <th>ProductName</th>
            <th>SupplierID</th>
            <th>CategoryID</th>
            <th>Unit</th>
            <th>Price</th>
          </tr>";

    $i = 1; 
    
    while($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td class='center'>" . $i++ . "</td>";
        echo "<td class='center'>" . $row["ProductID"] . "</td>";
        echo "<td>" . $row["ProductName"] . "</td>";
        echo "<td class='center'>" . $row["SupplierID"] . "</td>";
        echo "<td class='center'>" . $row["CategoryID"] . "</td>";
        echo "<td>" . $row["Unit"] . "</td>";
        echo "<td class='right'>" . number_format($row["Price"], 2) . "</td>"; // จัดรูปแบบราคา
        echo "</tr>";
    }
    echo "</table>";
    echo "<p class='center'>จำนวนรายการที่พบ: " . $result->num_rows . " รายการ</p>";
} else {
    echo "<p class='center'>0 results - ไม่พบข้อมูลสินค้า</p>";
}

$conn->close();
?>

<hr>
<p class='center'><a href="main.html">กลับหน้าหลัก (main.html)</a></p> 
</body>
</html>