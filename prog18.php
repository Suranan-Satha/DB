<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>ข้อ 18: Orders พร้อม ShipperName และจำนวน Order ต่อ Shipper > 50</title>
    <style>
        body { font-family: Tahoma, sans-serif; }
        h2 { text-align: center; }
        table { width: 95%; border-collapse: collapse; margin: 20px auto; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; text-align: center; }
        .center { text-align: center; }
    </style>
</head>
<body>

<?php
include 'db_connect.php'; 

$target_count = 50;

echo "<h2>ข้อ 18: รายละเอียดคำสั่งซื้อ (Orders) ของผู้จัดส่ง (Shipper) ที่มีจำนวนคำสั่งซื้อรวมสูงกว่า " . $target_count . " รายการ</h2>";

$sql = "SELECT 
            O.OrderID, 
            O.OrderDate,
            S.ShipperName,
            T.TotalOrders -- ดึงจำนวน Orders รวมของ Shipper นั้นๆ มาแสดงด้วย
        FROM 
            orders O
        INNER JOIN
            shippers S ON O.ShipperID = S.ShipperID
        INNER JOIN 
            (
                -- Subquery T: หารายชื่อ Shipper ที่มีจำนวน Order > 50
                SELECT 
                    ShipperID, 
                    COUNT(OrderID) AS TotalOrders 
                FROM 
                    orders 
                GROUP BY 
                    ShipperID
                HAVING 
                    COUNT(OrderID) > $target_count
            ) AS T ON O.ShipperID = T.ShipperID
        ORDER BY
            S.ShipperName ASC, O.OrderDate DESC";
            
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<table>";
    echo "<tr>
            <th>ลำดับที่</th>
            <th>OrderID</th>
            <th>OrderDate</th>
            <th>ShipperName (ผู้จัดส่ง)</th>
            <th>Total Orders (จำนวนรวมของ Shipper นี้)</th>
          </tr>";

    $i = 1; 
    
    while($row = $result->fetch_assoc()) {
        $order_date = date("d/m/Y", strtotime($row["OrderDate"])); 
        
        echo "<tr>";
        echo "<td class='center'>" . $i++ . "</td>";
        echo "<td class='center'>" . $row["OrderID"] . "</td>";
        echo "<td>" . $order_date . "</td>";
        echo "<td>" . $row["ShipperName"] . "</td>";
        echo "<td class='center'>" . $row["TotalOrders"] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
    echo "<p class='center'>จำนวนรายการคำสั่งซื้อที่พบ: " . $result->num_rows . " รายการ (ทั้งหมดมาจาก Shipper ที่มี Order รวม > " . $target_count . ")</p>";
} else {
    echo "<p class='center'>0 results - ไม่พบคำสั่งซื้อจาก Shipper ที่มีจำนวน Order รวมสูงกว่า " . $target_count . " รายการ</p>";
}

$conn->close();
?>

<hr>
<p class='center'><a href="main.html">กลับหน้าหลัก (main.html)</a></p>

</body>
</html>