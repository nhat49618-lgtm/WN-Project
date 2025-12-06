<?php
include '../connect.php';

if (isset($_GET['id'])) {
    $order_id = $_GET['id'];

    $sql_order = "SELECT * FROM orders WHERE id = $order_id";
    $result_order = $conn->query($sql_order);
    $order = $result_order->fetch_assoc();

    $sql_details = "SELECT order_details.*, products.name, products.image 
                    FROM order_details 
                    JOIN products ON order_details.product_id = products.id 
                    WHERE order_details.order_id = $order_id";
    $result_details = $conn->query($sql_details);
} else {
    header("Location: order_list.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Chi tiết đơn hàng #<?php echo $order_id; ?></title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; background: #f4f4f4; }
        .container { background: white; padding: 20px; border-radius: 5px; box-shadow: 0 0 10px rgba(0,0,0,0.1); max-width: 800px; margin: 0 auto; }
        .info-group { margin-bottom: 20px; border-bottom: 2px solid #eee; padding-bottom: 20px; }
        .info-group p { margin: 5px 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background-color: #f8f9fa; }
        .total-row { font-weight: bold; font-size: 18px; color: red; text-align: right; }
        .btn-back { display: inline-block; margin-bottom: 20px; text-decoration: none; color: blue; }
        img { width: 50px; height: 50px; object-fit: cover; border: 1px solid #ddd; }
    </style>
</head>
<body>

<div class="container">
    <a href="order_list.php" class="btn-back">&#8592; Quay lại danh sách</a>
    
    <h2>CHI TIẾT ĐƠN HÀNG #<?php echo $order['id']; ?></h2>
    
    <div class="info-group">
        <h3>Thông tin khách hàng</h3>
        <p><strong>Họ tên:</strong> <?php echo $order['customer_name']; ?></p>
        <p><strong>Số điện thoại:</strong> <?php echo $order['phone']; ?></p>
        <p><strong>Địa chỉ giao hàng:</strong> <?php echo $order['address']; ?></p>
        <p><strong>Ngày đặt:</strong> <?php echo $order['created_at']; ?></p>
    </div>

    <h3>Danh sách sản phẩm mua</h3>
    <table>
        <tr>
            <th>Hình ảnh</th>
            <th>Tên sản phẩm</th>
            <th>Số lượng</th>
            <th>Đơn giá</th>
            <th>Thành tiền</th>
        </tr>
        <?php 
        $grand_total = 0;
        while($row = $result_details->fetch_assoc()) { 
            $subtotal = $row['price'] * $row['quantity'];
            $grand_total += $subtotal;
        ?>
        <tr>
            <td><img src="../<?php echo $row['image']; ?>"></td>
            <td><?php echo $row['name']; ?></td>
            <td><?php echo $row['quantity']; ?></td>
            <td><?php echo number_format($row['price']); ?>đ</td>
            <td><?php echo number_format($subtotal); ?>đ</td>
        </tr>
        <?php } ?>
        
        <tr>
            <td colspan="4" style="text-align: right; font-weight: bold;">Tổng cộng:</td>
            <td style="font-weight: bold; color: red;"><?php echo number_format($grand_total); ?>đ</td>
        </tr>
    </table>
</div>

</body>
</html>