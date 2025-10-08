<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>ข้อ 11: Supplier และจำนวนสินค้าที่ราคาเกิน 30</title>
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

$target_price = 30.00;

echo "<h2>ข้อ 11: สรุปจำนวนสินค้าที่มีราคาสูงกว่า " . number_format($target_price, 2) . " บาท ของผู้จัดจำหน่ายแต่ละราย</h2>";

$sql = "SELECT 
            S.SupplierName, 
            COUNT(P.ProductID) AS CountHighPriceProducts
        FROM 
            suppliers S
        INNER JOIN 
            products P ON S.SupplierID = P.SupplierID
        WHERE 
            P.Price > $target_price
        GROUP BY
            S.SupplierName
        ORDER BY
            CountHighPriceProducts DESC, S.SupplierName ASC"; // จัดเรียงตามจำนวนสินค้าจากมากไปน้อย
            
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<table>";
    echo "<tr>
            <th>ลำดับที่</th>
            <th>SupplierName (ชื่อผู้จัดจำหน่าย)</th>
            <th>จำนวนสินค้าที่ราคา > " . number_format($target_price, 2) . "</th>
          </tr>";

    $i = 1; 
    
    while($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td class='center'>" . $i++ . "</td>";
        echo "<td>" . $row["SupplierName"] . "</td>";
        echo "<td class='center'>" . $row["CountHighPriceProducts"] . " รายการ</td>";
        echo "</tr>";
    }
    echo "</table>";
    echo "<p class='center'>จำนวนผู้จัดจำหน่ายที่พบ: " . $result->num_rows . " ราย</p>";
} else {
    echo "<p class='center'>0 results - ไม่พบสินค้าที่มีราคาสูงกว่า " . number_format($target_price, 2) . " บาท</p>";
}


$conn->close();
?>

<hr>
<p class='center'><a href="main.html">กลับหน้าหลัก (main.html)</a></p>

</body>
</html>