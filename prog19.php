<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>ข้อ 19: สรุปข้อมูลสินค้าตาม Category</title>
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

echo "<h2>ข้อ 19: สรุปจำนวนสินค้า ราคาสูงสุด และราคาต่ำสุด แยกตามหมวดหมู่ (Category)</h2>";

$sql = "SELECT 
            C.CategoryID, 
            C.CategoryName,
            COUNT(P.ProductID) AS TotalProducts,
            MAX(P.Price) AS MaxPrice,
            MIN(P.Price) AS MinPrice
        FROM 
            categories C
        INNER JOIN 
            products P ON C.CategoryID = P.CategoryID
        GROUP BY
            C.CategoryID, C.CategoryName
        ORDER BY
            C.CategoryName ASC"; 
            
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<table>";
    echo "<tr>
            <th>ลำดับที่</th>
            <th>CategoryID</th>
            <th>CategoryName (ชื่อหมวดหมู่)</th>
            <th>Total Products (จำนวนสินค้า)</th>
            <th>Max Price (ราคาสูงสุด)</th>
            <th>Min Price (ราคาต่ำสุด)</th>
          </tr>";

    $i = 1; 
    
    while($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td class='center'>" . $i++ . "</td>";
        echo "<td class='center'>" . $row["CategoryID"] . "</td>";
        echo "<td>" . $row["CategoryName"] . "</td>";
        echo "<td class='center'>" . $row["TotalProducts"] . " รายการ</td>";
        echo "<td class='right'>" . number_format($row["MaxPrice"], 2) . " บาท</td>";
        echo "<td class='right'>" . number_format($row["MinPrice"], 2) . " บาท</td>";
        echo "</tr>";
    }
    echo "</table>";
    echo "<p class='center'>จำนวนหมวดหมู่ที่พบ: " . $result->num_rows . " หมวดหมู่</p>";
} else {
    echo "<p class='center'>0 results - ไม่พบข้อมูลสินค้า</p>";
}

$conn->close();
?>

<hr>
<p class='center'><a href="main.html">กลับหน้าหลัก (main.html)</a></p>

</body>
</html>