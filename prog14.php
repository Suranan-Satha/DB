<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>ข้อ 14: ชื่อสินค้าที่ราคาสูงสุดในแต่ละ Category</title>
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

echo "<h2>ข้อ 14: ชื่อสินค้าที่ราคาสูงที่สุดในแต่ละหมวดหมู่ (Category)</h2>";

$sql = "SELECT 
            P.ProductName, 
            P.Price, 
            C.CategoryName
        FROM 
            products P
        INNER JOIN
            categories C ON P.CategoryID = C.CategoryID
        WHERE 
            P.Price = (
                SELECT MAX(P2.Price) 
                FROM products P2 
                WHERE P2.CategoryID = P.CategoryID
            )
        ORDER BY
            C.CategoryName ASC";
            
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<table>";
    echo "<tr>
            <th>ลำดับที่</th>
            <th>CategoryName (ชื่อหมวดหมู่)</th>
            <th>ProductName (ชื่อสินค้า)</th>
            <th>Price (ราคาสูงสุดในหมวด)</th>
          </tr>";

    $i = 1; 
    
    while($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td class='center'>" . $i++ . "</td>";
        echo "<td>" . $row["CategoryName"] . "</td>";
        echo "<td>" . $row["ProductName"] . "</td>";
        echo "<td class='right'>" . number_format($row["Price"], 2) . "</td>"; 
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