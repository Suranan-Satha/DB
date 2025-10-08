<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>ข้อ 13: Supplier และราคาสูงสุด</title>
    <style>
        body { font-family: Tahoma, sans-serif; }
        h2 { text-align: center; }
        table { width: 75%; border-collapse: collapse; margin: 20px auto; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; text-align: center; }
        .center { text-align: center; }
        .right { text-align: right; }
    </style>
</head>
<body>

<?php
include 'db_connect.php'; 

echo "<h2>ข้อ 13: ชื่อผู้จัดจำหน่าย (SupplierName) และราคาสูงสุดของสินค้าที่ขาย</h2>";

$sql = "SELECT 
            S.SupplierName, 
            MAX(P.Price) AS MaxPrice
        FROM 
            suppliers S
        INNER JOIN 
            products P ON S.SupplierID = P.SupplierID
        GROUP BY
            S.SupplierName
        ORDER BY
            MaxPrice DESC, S.SupplierName ASC"; 
            
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<table>";
    echo "<tr>
            <th>ลำดับที่</th>
            <th>SupplierName (ชื่อผู้จัดจำหน่าย)</th>
            <th>MaxPrice (ราคาสูงสุดของสินค้า)</th>
          </tr>";

    $i = 1; 
    
    while($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td class='center'>" . $i++ . "</td>";
        echo "<td>" . $row["SupplierName"] . "</td>";
        echo "<td class='right'>" . number_format($row["MaxPrice"], 2) . " บาท</td>";
        echo "</tr>";
    }
    echo "</table>";
    echo "<p class='center'>จำนวนผู้จัดจำหน่ายที่พบ: " . $result->num_rows . " ราย</p>";
} else {
    echo "<p class='center'>0 results - ไม่พบข้อมูลสินค้า</p>";
}

$conn->close();
?>

<hr>
<p class='center'><a href="main.html">กลับหน้าหลัก (main.html)</a></p>

</body>
</html>