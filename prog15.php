<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>ข้อ 15: Orders ของ CustomerID = 20 พร้อม ShipperName</title>
    <style>
        body { font-family: Tahoma, sans-serif; }
        h2 { text-align: center; }
        table { width: 90%; border-collapse: collapse; margin: 20px auto; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; text-align: center; }
        .center { text-align: center; }
    </style>
</head>
<body>

<?php
include 'db_connect.php'; 

$target_customer_id = 20;

echo "<h2>ข้อ 15: คำสั่งซื้อ (Orders) ของ Customer ID = " . $target_customer_id . " พร้อมชื่อผู้จัดส่ง (Shipper)</h2>";

$sql = "SELECT 
            O.OrderID, 
            O.OrderDate, 
            O.ShipperID,
            S.ShipperName
        FROM 
            orders O
        INNER JOIN 
            shippers S ON O.ShipperID = S.ShipperID
        WHERE
            O.CustomerID = $target_customer_id
        ORDER BY
            O.OrderDate DESC"; 
            
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<table>";
    echo "<tr>
            <th>ลำดับที่</th>
            <th>OrderID</th>
            <th>OrderDate</th>
            <th>ShipperName (ผู้จัดส่ง)</th>
          </tr>";

    $i = 1; 
    
    while($row = $result->fetch_assoc()) {
        $order_date = date("d/m/Y", strtotime($row["OrderDate"])); 
        
        echo "<tr>";
        echo "<td class='center'>" . $i++ . "</td>";
        echo "<td class='center'>" . $row["OrderID"] . "</td>";
        echo "<td>" . $order_date . "</td>";
        echo "<td>" . $row["ShipperName"] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
    echo "<p class='center'>จำนวนรายการที่พบ: " . $result->num_rows . " รายการ</p>";
} else {
    echo "<p class='center'>0 results - ไม่พบข้อมูลคำสั่งซื้อของ Customer ID = " . $target_customer_id . "</p>";
}

$conn->close();
?>

<hr>
<p class='center'><a href="main.html">กลับหน้าหลัก (main.html)</a></p>

</body>
</html>