<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>ข้อ 16: Supplier, จำนวนสินค้า, และราคาเฉลี่ย > 25</title>
    <style>
        body { font-family: Tahoma, sans-serif; }
        h2 { text-align: center; }
        table { width: 80%; border-collapse: collapse; margin: 20px auto; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; text-align: center; }
        .center { text-align: center; }
        .right { text-align: right; }
    </style>
</head>
<body>

<?php
include 'db_connect.php'; 

$target_avg_price = 25.00;

echo "<h2>ข้อ 16: ผู้จัดจำหน่ายที่มีราคาสินค้าเฉลี่ยสูงกว่า " . number_format($target_avg_price, 2) . " บาท</h2>";

$sql = "SELECT 
            S.SupplierName, 
            COUNT(P.ProductID) AS TotalProducts,
            AVG(P.Price) AS AveragePrice
        FROM 
            suppliers S
        INNER JOIN 
            products P ON S.SupplierID = P.SupplierID
        GROUP BY
            S.SupplierName
        HAVING
            AVG(P.Price) > $target_avg_price
        ORDER BY
            AveragePrice DESC";
            
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<table>";
    echo "<tr>
            <th>ลำดับที่</th>
            <th>SupplierName (ชื่อผู้จัดจำหน่าย)</th>
            <th>Total Products (จำนวนสินค้า)</th>
            <th>Average Price (ราคาเฉลี่ย)</th>
          </tr>";

    $i = 1; 
    
    while($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td class='center'>" . $i++ . "</td>";
        echo "<td>" . $row["SupplierName"] . "</td>";
        echo "<td class='center'>" . $row["TotalProducts"] . " รายการ</td>";
        echo "<td class='right'>" . number_format($row["AveragePrice"], 2) . " บาท</td>";
        echo "</tr>";
    }
    echo "</table>";
    echo "<p class='center'>จำนวนผู้จัดจำหน่ายที่พบ: " . $result->num_rows . " ราย</p>";
} else {
    echo "<p class='center'>0 results - ไม่พบผู้จัดจำหน่ายที่มีราคาสินค้าเฉลี่ยสูงกว่า " . number_format($target_avg_price, 2) . " บาท</p>";
}


$conn->close();
?>

<hr>
<p class='center'><a href="main.html">กลับหน้าหลัก (main.html)</a></p>

</body>
</html>