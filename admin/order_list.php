<?php
include '../connect.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin - Đơn hàng</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background-color: #f4f4f4; }
        .menu { margin-bottom: 20px; border-bottom: 1px solid #ccc; padding-bottom: 10px; }
        .menu a { margin-right: 20px; text-decoration: none; color: blue; font-weight: bold; }
    </style>
</head>
<body>
    <div class="menu">
    <a href="index.php">Trang Chủ</a>
    <a href="product_list.php">Danh Sách SP</a> <a href="product_add.php">Thêm Sản Phẩm</a>
    <a href="order_list.php">Quản Lý Đơn Hàng</a>
    <a href="../index.php" target="_blank">Xem Website</a>
    <a href="logout.php" style="float:right; color:red;">Đăng xuất</a>
</div>

    <h2>DANH SÁCH ĐƠN HÀNG</h2>

    <table>
        <tr>
            <th>Mã Đơn</th>
            <th>Tên Khách</th>
            <th>SĐT</th>
            <th>Địa chỉ</th>
            <th>Tổng tiền</th>
            <th>Ngày đặt</th>
            <th>Chi tiết</th>
        </tr>
        <?php
        $sql = "SELECT * FROM orders ORDER BY id DESC";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
        ?>
            <tr>
                <td>#<?php echo $row['id']; ?></td>
                <td><?php echo $row['customer_name']; ?></td>
                <td><?php echo $row['phone']; ?></td>
                <td><?php echo $row['address']; ?></td>
                <td style="color:red; font-weight:bold;">
                    <?php echo number_format($row['total_money'], 0, ',', '.'); ?>đ
                </td>
                <td><?php echo $row['created_at']; ?></td>
                <td>
                    <a href="order_detail.php?id=<?php echo $row['id']; ?>" style="color:blue; font-weight:bold;">Xem chi tiết</a>
                </td>
            </tr>
        <?php 
            }
        } else {
            echo "<tr><td colspan='7'>Chưa có đơn hàng nào.</td></tr>";
        }
        ?>
    </table>
</body>
</html>