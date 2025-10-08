<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>ข้อ 12: Orders ที่เกิดในเดือน 12 ปี 1996</title>
    <style>
        body { font-family: Tahoma, sans-serif; }
        h2 { text-align: center; }
        table { width: 80%; border-collapse: collapse; margin: 20px auto; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; text-align: center; }
        .center { text-align: center; }
    </style>
</head>
<body>

<?php
include 'db_connect.php'; 

$target_month = 12;
$target_year = 1996;

echo "<h2>ข้อ 12: คำสั่งซื้อ (Orders) ที่เกิดขึ้นในเดือน " . $target_month . " ปี " . $target_year . "</h2>";

$sql = "SELECT 
            OrderID, 
            CustomerID, 
            OrderDate
        FROM 
            orders
        WHERE 
            MONTH(OrderDate) = $target_month
        AND 
            YEAR(OrderDate) = $target_year
        ORDER BY
            OrderDate ASC"; 
            
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<table>";
    echo "<tr>
            <th>ลำดับที่</th>
            <th>OrderID</th>
            <th>CustomerID</th>
            <th>OrderDate</th>
          </tr>";

    $i = 1; 
    
    while($row = $result->fetch_assoc()) {
        $order_date = date("d/m/Y", strtotime($row["OrderDate"])); 
        
        echo "<tr>";
        echo "<td class='center'>" . $i++ . "</td>";
        echo "<td class='center'>" . $row["OrderID"] . "</td>";
        echo "<td class='center'>" . $row["CustomerID"] . "</td>";
        echo "<td>" . $order_date . "</td>";
        echo "</tr>";
    }
    echo "</table>";
    echo "<p class='center'>จำนวนรายการที่พบ: " . $result->num_rows . " รายการ</p>";
} else {
    echo "<p class='center'>0 results - ไม่พบข้อมูลคำสั่งซื้อในเดือน " . $target_month . " ปี " . $target_year . "</p>";
}

$conn->close();
?>

<hr>
<p class='center'><a href="main.html">กลับหน้าหลัก (main.html)</a></p>

</body>
</html>