<?php
include 'connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['btn_pay'])) {
    
    $fullname = $_POST['fullname'];
    $phone = $_POST['phone'];
    $address = $_POST['address_detail'] . ", " . $_POST['district'] . ", " . $_POST['city'];
    
    $total_money = 0;
    if (isset($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $product_id => $qty) {
            $sql = "SELECT price FROM products WHERE id = $product_id";
            $res = $conn->query($sql);
            $row = $res->fetch_assoc();
            $total_money += ($row['price'] * $qty);
        }
    }
    
    $sql_insert_order = "INSERT INTO orders (customer_name, phone, address, total_money) 
                         VALUES ('$fullname', '$phone', '$address', '$total_money')";
    
    if ($conn->query($sql_insert_order) === TRUE) {
        $order_id = $conn->insert_id;
        
        foreach ($_SESSION['cart'] as $product_id => $qty) {
            $sql_p = "SELECT price FROM products WHERE id = $product_id";
            $res_p = $conn->query($sql_p);
            $row_p = $res_p->fetch_assoc();
            $price = $row_p['price'];
            
            $sql_insert_detail = "INSERT INTO order_details (order_id, product_id, quantity, price) 
                                  VALUES ('$order_id', '$product_id', '$qty', '$price')";
            $conn->query($sql_insert_detail);

            $sql_update_stock = "UPDATE products SET quantity = quantity - $qty WHERE id = $product_id";
            $conn->query($sql_update_stock);
        }
        
        unset($_SESSION['cart']);
        echo "<script>alert('Đặt hàng thành công! Cảm ơn bạn.'); window.location.href='index.php';</script>";
        exit;
    } else {
        echo "Lỗi: " . $conn->error;
    }
}

include 'header.php';
?>

<section class="delivery">
   <div class="container">
        <form action="" method="POST">
            <div class="delivery-top-wrap">
                <div class="delivery-top">
                    <div class="delivery-top-cart delivery-top-item">
                        <i class="ri-shopping-cart-2-line"></i>
                    </div>
                    <div class="delivery-top-adress delivery-top-item">
                        <i class="ri-map-pin-line"></i>
                    </div>
                    <div class="deliveryt-top-payment delivery-top-item">
                        <i class="ri-cash-line"></i>
                    </div>
                </div>
            </div>
            
            <div class="delivery-content">
                <div class="delivery-content-left">
                    <p>Vui lòng chọn địa chỉ giao hàng</p>
                    <div class="delivery-content-left-input-top">
                        <div class="delivery-content-left-input-top-item">
                            <label>Họ Tên <span style="color:red">*</span></label>
                            <input type="text" name="fullname" required>
                        </div>
                        <div class="delivery-content-left-input-top-item">
                            <label>Điện thoại <span style="color:red">*</span></label>
                            <input type="text" name="phone" required>
                        </div>
                        <div class="delivery-content-left-input-top-item">
                            <label>Tỉnh/TP <span style="color:red">*</span></label>
                            <input type="text" name="city" required>
                        </div>
                        <div class="delivery-content-left-input-top-item">
                            <label>Quận/Huyện <span style="color:red">*</span></label>
                            <input type="text" name="district" required>
                        </div>
                    </div>
                    <div class="delivery-content-left-input-bottom">
                        <div class="delivery-content-left-input-top-item">
                            <label>Địa chỉ cụ thể <span style="color:red">*</span></label>
                            <input type="text" name="address_detail" required>
                        </div>
                    </div>
                    <div class="delivery-content-left-button">
                        <a href="cart.php"><span>&#171;</span>Quay lại giỏ hàng</a>
                        <button type="submit" name="btn_pay" style="font-weight:bold;">THANH TOÁN VÀ GIAO HÀNG</button>
                    </div>
                </div>

                <div class="delivery-content-right">
                    <table>
                        <tr>
                            <th>Tên sản phẩm</th>
                            <th>SL</th>
                            <th>Thành tiền</th>
                        </tr>
                        <?php
                        $sub_total = 0;
                        if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
                            foreach ($_SESSION['cart'] as $id => $qty) {
                                $sql = "SELECT * FROM products WHERE id = $id";
                                $res = $conn->query($sql);
                                $row = $res->fetch_assoc();
                                $total = $row['price'] * $qty;
                                $sub_total += $total;
                        ?>
                        <tr>
                            <td><?php echo $row['name']; ?></td>
                            <td><?php echo $qty; ?></td>
                            <td><p><?php echo number_format($total, 0, ',', '.'); ?><sup>đ</sup></p></td>
                        </tr>
                        <?php 
                            }
                        } 
                        $vat = $sub_total * 0.1;
                        $grand_total = $sub_total + $vat;
                        ?>
                        <tr>
                            <td style="font-weight:bold" colspan="2">Tổng tiền hàng</td>
                            <td style="font-weight:bold"><p><?php echo number_format($sub_total, 0, ',', '.'); ?><sup>đ</sup></p></td>
                        </tr>
                        <tr>
                            <td style="font-weight:bold" colspan="2">Thuế VAT (10%)</td>
                            <td style="font-weight:bold"><p><?php echo number_format($vat, 0, ',', '.'); ?><sup>đ</sup></p></td>
                        </tr>
                        <tr>
                            <td style="font-weight:bold" colspan="2">TỔNG THANH TOÁN</td>
                            <td style="font-weight:bold"><p><?php echo number_format($grand_total, 0, ',', '.'); ?><sup>đ</sup></p></td>
                        </tr>
                    </table>
                </div>
            </div>
        </form>
    </div>
</section>

<?php include 'footer.php'; ?>