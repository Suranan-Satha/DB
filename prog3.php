<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>ข้อ 3: สินค้าใน Category ID = 1</title>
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

$target_category_id = 1;
// สร้างตัวแปรสำหรับเก็บชื่อหมวดหมู่
$category_name = "ไม่พบหมวดหมู่"; 

// 1. ดึงชื่อหมวดหมู่มาก่อน
$cat_sql = "SELECT CategoryName FROM categories WHERE CategoryID = $target_category_id";
$cat_result = $conn->query($cat_sql);

if ($cat_result && $cat_result->num_rows > 0) {
    $cat_row = $cat_result->fetch_assoc();
    $category_name = $cat_row['CategoryName'];
}
// ---------------------------------------------

echo "<h2>ข้อ 3: รายการสินค้าในหมวดหมู่ (" . $category_name . " - Category ID = " . $target_category_id . ")</h2>";

$sql = "SELECT 
            P.ProductID, 
            P.ProductName, 
            P.Price, 
            P.Unit, 
            C.CategoryName
        FROM 
            products P
        INNER JOIN 
            categories C ON P.CategoryID = C.CategoryID
        WHERE 
            P.CategoryID = $target_category_id
        ORDER BY
            P.ProductName ASC"; 
            
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<table>";
    echo "<tr>
            <th>ลำดับที่</th>
            <th>ProductID</th>
            <th>ProductName</th>
            <th>CategoryName</th>
            <th>Unit</th>
            <th>Price</th>
          </tr>";

    $i = 1; 
    
    while($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td class='center'>" . $i++ . "</td>";
        echo "<td class='center'>" . $row["ProductID"] . "</td>";
        echo "<td>" . $row["ProductName"] . "</td>";
        echo "<td>" . $row["CategoryName"] . "</td>"; 
        echo "<td>" . $row["Unit"] . "</td>";
        echo "<td class='right'>" . number_format($row["Price"], 2) . "</td>"; 
        echo "</tr>";
    }
    echo "</table>";
    
    // แก้ไข: ใช้ตัวแปร $category_name ที่ดึงมาด้านบน แทนการใช้ $row["CategoryName"] 
    // เพราะ $row เป็น NULL หลังจบ loop
    echo "<p class='center'>จำนวนรายการที่พบ: " . $result->num_rows . " รายการในหมวดหมู่ " . $category_name . "</p>";
} else {
    echo "<p class='center'>0 results - ไม่พบข้อมูลสินค้าใน Category ID = " . $target_category_id . "</p>";
}

$conn->close();
?>

<hr>
<p class='center'><a href="main.html">กลับหน้าหลัก (main.html)</a></p>

</body>
</html>