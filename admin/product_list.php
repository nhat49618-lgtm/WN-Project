<?php
include '../connect.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin - Danh sách sản phẩm</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        .menu { margin-bottom: 20px; border-bottom: 1px solid #ccc; padding-bottom: 10px; }
        .menu a { margin-right: 20px; text-decoration: none; color: blue; font-weight: bold; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f4f4f4; }
        img { width: 50px; height: 50px; object-fit: cover; }
        .btn-edit { background: #ffc107; color: black; padding: 5px 10px; text-decoration: none; border-radius: 4px; }
        .btn-delete { background: #dc3545; color: white; padding: 5px 10px; text-decoration: none; border-radius: 4px; margin-left: 5px;}
    </style>
</head>
<body>
    <div class="menu">
        <a href="index.php">Trang Chủ</a>
        <a href="product_list.php">Danh Sách SP</a> <a href="product_add.php">Thêm Sản Phẩm</a>
        <a href="order_list.php">Quản Lý Đơn Hàng</a>
        <a href="../index.php" target="_blank">Xem Website</a>
    </div>

    <h2>QUẢN LÝ DANH SÁCH SẢN PHẨM</h2>
    <a href="product_add.php" style="background:green; color:white; padding:10px; text-decoration:none;">+ Thêm mới</a>

    <table>
        <tr>
            <th>ID</th>
            <th>Hình ảnh</th>
            <th>Tên sản phẩm</th>
            <th>Giá</th>
            <th>Kho</th> <th>Xuất xứ</th>
            <th>Hành động</th>
        </tr>
        <?php
        $sql = "SELECT * FROM products ORDER BY id DESC";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
        ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><img src="../<?php echo $row['image']; ?>"></td>
                <td><?php echo $row['name']; ?></td>
                <td><?php echo number_format($row['price']); ?>đ</td>
                <td style="font-weight:bold; color:blue;"><?php echo $row['quantity']; ?></td>
                <td><?php echo $row['origin']; ?></td>
                <td>
                    <a href="product_edit.php?id=<?php echo $row['id']; ?>" class="btn-edit">Sửa</a>
                    
                    <a href="product_delete.php?id=<?php echo $row['id']; ?>" class="btn-delete" onclick="return confirm('Bạn chắc chắn muốn xóa?')">Xóa</a>
                </td>
            </tr>
        <?php 
            }
        } else {
            echo "<tr><td colspan='7'>Chưa có sản phẩm nào.</td></tr>";
        }
        ?>
    </table>
</body>
</html>