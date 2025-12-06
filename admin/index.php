<?php
include '../connect.php';

$sql_product = "SELECT count(*) as total_products FROM products";
$result_p = $conn->query($sql_product);
$row_p = $result_p->fetch_assoc();
$count_products = $row_p['total_products'];

$sql_order = "SELECT count(*) as total_orders FROM orders";
$result_o = $conn->query($sql_order);
$row_o = $result_o->fetch_assoc();
$count_orders = $row_o['total_orders'];

$sql_money = "SELECT sum(total_money) as total_revenue FROM orders";
$result_m = $conn->query($sql_money);
$row_m = $result_m->fetch_assoc();
$total_revenue = $row_m['total_revenue'] ? $row_m['total_revenue'] : 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - WN Project</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; background-color: #f4f6f9; }
 
        .menu { background: white; padding: 15px; margin-bottom: 20px; border-radius: 5px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .menu a { margin-right: 20px; text-decoration: none; color: #333; font-weight: bold; }
        .menu a:hover { color: blue; }
        
        .dashboard-stats { display: flex; gap: 20px; margin-top: 30px; }
        
        .stat-box { 
            flex: 1; 
            background: white; 
            padding: 30px; 
            border-radius: 8px; 
            box-shadow: 0 2px 5px rgba(0,0,0,0.05); 
            text-align: center;
        }
        
        .stat-box h3 { margin: 0 0 10px; color: #888; font-size: 16px; text-transform: uppercase; }
        .stat-box p { font-size: 35px; font-weight: bold; margin: 0; color: #333; }

        .stat-box.products { border-top: 4px solid #17a2b8; }
        .stat-box.orders { border-top: 4px solid #ffc107; }
        .stat-box.revenue { border-top: 4px solid #28a745; }
        .stat-box.revenue p { color: #28a745; }
        
        .welcome { background: #fff; padding: 20px; border-radius: 8px; margin-bottom: 20px;}
    </style>
</head>
<body>

    <div class="menu">
        <a href="index.php" style="color:blue;">Trang Chủ</a>
        <a href="product_list.php">Danh Sách SP</a>
        <a href="product_add.php">Thêm Sản Phẩm</a>
        <a href="order_list.php">Quản Lý Đơn Hàng</a>
        <a href="../index.php" target="_blank" style="float:right; color:red;">Xem Website &#8594;</a>
    </div>

    <div class="welcome">
        <h2>Xin chào, Admin! 👋</h2>
        <p>Đây là bảng điều khiển quản trị website bán hàng của bạn.</p>
    </div>

    <div class="dashboard-stats">
        
        <div class="stat-box products">
            <h3>Tổng Sản Phẩm</h3>
            <p><?php echo $count_products; ?></p>
        </div>
        
        <div class="stat-box orders">
            <h3>Tổng Đơn Hàng</h3>
            <p><?php echo $count_orders; ?></p>
        </div>

        <div class="stat-box revenue">
            <h3>Tổng Doanh Thu</h3>
            <p><?php echo number_format($total_revenue, 0, ',', '.'); ?>đ</p>
        </div>
        
    </div>

</body>
</html>