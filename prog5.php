<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>ข้อ 5: สินค้าที่ราคา > 30 และ Supplier จาก USA</title>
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

$target_price = 30.00;
$target_country = 'USA';

echo "<h2>ข้อ 5: รายการสินค้าที่มีราคาสูงกว่า " . number_format($target_price, 2) . " บาท และผู้จัดจำหน่ายอยู่ใน " . $target_country . "</h2>";

$sql = "SELECT 
            P.ProductID,
            P.ProductName, 
            P.Price, 
            S.SupplierName,
            S.Country
        FROM 
            products P
        INNER JOIN 
            suppliers S ON P.SupplierID = S.SupplierID
        WHERE 
            P.Price > $target_price
        AND 
            S.Country = '$target_country'
        ORDER BY
            P.Price DESC"; 
            
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<table>";
    echo "<tr>
            <th>ลำดับที่</th>
            <th>ProductID</th>
            <th>ProductName</th>
            <th>Price</th>
            <th>SupplierName</th>
            <th>Country</th>
          </tr>";

    $i = 1; 
    
    while($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td class='center'>" . $i++ . "</td>";
        echo "<td class='center'>" . $row["ProductID"] . "</td>";
        echo "<td>" . $row["ProductName"] . "</td>";
        echo "<td class='right'>" . number_format($row["Price"], 2) . "</td>"; 
        echo "<td>" . $row["SupplierName"] . "</td>";
        echo "<td class='center'>" . $row["Country"] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
    echo "<p class='center'>จำนวนรายการที่พบ: " . $result->num_rows . " รายการ</p>";
} else {
    echo "<p class='center'>0 results - ไม่พบสินค้าที่ตรงตามเงื่อนไข (ราคา > 30 และ Country = USA)</p>";
}

$conn->close();
?>

<hr>
<p class='center'><a href="main.html">กลับหน้าหลัก (main.html)</a></p>

</body>
</html>