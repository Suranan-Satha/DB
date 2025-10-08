<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>ข้อ 2: ชื่อสินค้า ราคา และชื่อผู้ผลิต</title>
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

echo "<h2>ข้อ 2: ชื่อสินค้า ราคา และชื่อผู้ผลิต</h2>";

$sql = "SELECT 
            P.ProductName, 
            P.Price, 
            S.SupplierName
        FROM 
            products P
        INNER JOIN 
            suppliers S ON P.SupplierID = S.SupplierID
        ORDER BY
            P.ProductName ASC";
            
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<table>";
    echo "<tr>
            <th>ลำดับที่</th>
            <th>ชื่อสินค้า (ProductName)</th>
            <th>ราคา (Price)</th>
            <th>ชื่อผู้ผลิต (SupplierName)</th>
          </tr>";

    $i = 1; 
    
    while($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td class='center'>" . $i++ . "</td>";
        echo "<td>" . $row["ProductName"] . "</td>";
        echo "<td class='right'>" . number_format($row["Price"], 2) . "</td>"; 
        echo "<td>" . $row["SupplierName"] . "</td>";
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