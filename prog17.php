<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>ข้อ 17: Supplier และสินค้าที่ราคาต่ำสุด</title>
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

echo "<h2>ข้อ 17: ชื่อผู้จัดจำหน่าย (Supplier) และสินค้าที่ราคาต่ำที่สุด</h2>";

$sql = "SELECT 
            S.SupplierName, 
            P.ProductName, 
            P.Price
        FROM 
            products P
        INNER JOIN
            suppliers S ON P.SupplierID = S.SupplierID
        WHERE 
            P.Price = (
                SELECT MIN(P2.Price) 
                FROM products P2 
                WHERE P2.SupplierID = P.SupplierID
            )
        ORDER BY
            S.SupplierName ASC";
            
$result = $conn->query($sql);


if ($result->num_rows > 0) {
    echo "<table>";
    echo "<tr>
            <th>ลำดับที่</th>
            <th>SupplierName (ชื่อผู้จัดจำหน่าย)</th>
            <th>ProductName (สินค้าที่ราคาต่ำสุด)</th>
            <th>Price (ราคาต่ำสุด)</th>
          </tr>";

    $i = 1; 
    
    while($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td class='center'>" . $i++ . "</td>";
        echo "<td>" . $row["SupplierName"] . "</td>";
        echo "<td>" . $row["ProductName"] . "</td>";
        echo "<td class='right'>" . number_format($row["Price"], 2) . " บาท</td>"; 
        echo "</tr>";
    }
    echo "</table>";
    echo "<p class='center'>จำนวนผู้จัดจำหน่ายที่พบ: " . $result->num_rows . " รายการ</p>";
} else {
    echo "<p class='center'>0 results - ไม่พบข้อมูลสินค้า</p>";
}

$conn->close();
?>

<hr>
<p class='center'><a href="main.html">กลับหน้าหลัก (main.html)</a></p>

</body>
</html>