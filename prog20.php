<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>ข้อ 20: OrderID และจำนวนสินค้าจาก Supplier ใน USA</title>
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

$target_country = 'USA';

echo "<h2>ข้อ 20: สรุป OrderID และจำนวนสินค้าทั้งหมดที่มาจากผู้จัดจำหน่ายในประเทศ " . $target_country . "</h2>";

$sql = "SELECT 
            OD.OrderID, 
            O.OrderDate,
            SUM(OD.Quantity) AS TotalQuantityFromUSA
        FROM 
            orderdetails OD
        INNER JOIN
            products P ON OD.ProductID = P.ProductID
        INNER JOIN
            suppliers S ON P.SupplierID = S.SupplierID
        INNER JOIN
            orders O ON OD.OrderID = O.OrderID
        WHERE 
            S.Country = '$target_country'
        GROUP BY
            OD.OrderID, O.OrderDate -- จัดกลุ่มตาม OrderID
        ORDER BY
            O.OrderDate DESC, OD.OrderID ASC"; 
            
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<table>";
    echo "<tr>
            <th>ลำดับที่</th>
            <th>OrderID</th>
            <th>OrderDate</th>
            <th>Total Quantity (จำนวนสินค้าจาก USA รวม)</th>
          </tr>";

    $i = 1; 
    
    while($row = $result->fetch_assoc()) {
        $order_date = date("d/m/Y", strtotime($row["OrderDate"])); 
        
        echo "<tr>";
        echo "<td class='center'>" . $i++ . "</td>";
        echo "<td class='center'>" . $row["OrderID"] . "</td>";
        echo "<td>" . $order_date . "</td>";
        echo "<td class='center'>" . number_format($row["TotalQuantityFromUSA"]) . " ชิ้น</td>"; 
        echo "</tr>";
    }
    echo "</table>";
    echo "<p class='center'>จำนวน Order ที่มีสินค้าจาก " . $target_country . " : " . $result->num_rows . " รายการ</p>";
} else {
    echo "<p class='center'>0 results - ไม่พบคำสั่งซื้อที่มีสินค้าจากผู้จัดจำหน่ายในประเทศ " . $target_country . "</p>";
}

$conn->close();
?>

<hr>
<p class='center'><a href="main.html">กลับหน้าหลัก (main.html)</a></p>

</body>
</html>