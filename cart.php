<?php
include 'connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'add') {
    $id = intval($_POST['id']);         
    $quantity = intval($_POST['quantity']); 
    
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    
    if (isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id] += $quantity;
    } else {
        $_SESSION['cart'][$id] = $quantity;
    }
    
    header("Location: cart.php");
    exit;
}

if (isset($_GET['action']) && $_GET['action'] == 'delete') {
    $id = intval($_GET['id']);
    unset($_SESSION['cart'][$id]);
    header("Location: cart.php");
    exit;
}

include 'header.php';
?>

<section class="cart">
    <div class="container">
        <div class="cart-top-wrap">
            <div class="cart-top">
                <div class="cart-top-cart cart-top-item">
                    <i class="ri-shopping-cart-2-line"></i>
                </div>
                <div class="cart-top-adress cart-top-item">
                    <i class="ri-map-pin-line"></i>
                </div>
                <div class="cart-top-payment cart-top-item">
                    <i class="ri-cash-line"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="container">
        <div class="cart-content">
            <div class="cart-content-left">
               <table>
                    <tr>
                        <th>Sản phẩm</th>
                        <th>Tên sản phẩm</th>
                        <th>Màu/Size</th>
                        <th>SL</th>
                        <th>Thành tiền</th>
                        <th>Xóa</th>
                    </tr>

                    <?php
                    $total_money = 0;

                    if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
                     
                        foreach ($_SESSION['cart'] as $product_id => $quantity) {
                           
                            $sql = "SELECT * FROM products WHERE id = $product_id";
                            $result = $conn->query($sql);
                            $row = $result->fetch_assoc();

                            $subtotal = $row['price'] * $quantity;
                
                            $total_money += $subtotal;
                    ?>
                        <tr>
                            <td><img src="<?php echo $row['image']; ?>" alt=""></td>
                            <td><p><?php echo $row['name']; ?></p></td>
                            <td>
                                <img style="width: 30px; height:30px; border-radius: 50%;" src="images/anhmau1.jpg" alt="">
                                <p>L</p>
                            </td>
                            <td>
                                <input type="number" value="<?php echo $quantity; ?>" min="1" readonly>
                            </td>
                            <td><p><?php echo number_format($subtotal, 0, ',', '.'); ?><sup>đ</sup></p></td>
                            
                            <td><a href="cart.php?action=delete&id=<?php echo $product_id; ?>"><span>X</span></a></td>
                        </tr>
                    <?php 
                        } 
                    } else {
                        echo "<tr><td colspan='6' style='padding:20px; font-weight:bold;'>Giỏ hàng đang trống!</td></tr>";
                    }
                    ?>
                </table>
            </div>

            <div class="cart-content-right">
                <table>
                    <tr>
                         <th colspan="2">TỔNG TIỀN GIỎ HÀNG</th>
                    </tr>
                    <tr>
                        <td>TỔNG SẢN PHẨM</td>
                        <td><?php echo isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0; ?></td>
                    </tr>
                    <tr>
                        <td>TỔNG TIỀN HÀNG</td>
                        <td><p><?php echo number_format($total_money, 0, ',', '.'); ?><sup>đ</sup></p></td>
                    </tr>
                    <tr>
                        <td>TẠM TÍNH</td>
                        <td style="color: black; font-weight: bold;"><p><?php echo number_format($total_money, 0, ',', '.'); ?><sup>đ</sup></p></td>
                    </tr>
                </table> 
                
                <div class="cart-content-right-text">
                    <p>Bạn sẽ được miễn phí ship khi đơn hàng của bạn có tổng giá trị trên 2.000.000 đ</p>
                </div>
                
                <div class="cart-content-right-button">
                    <a href="category.php"><button>TIẾP TỤC MUA SẮM</button></a>
                    
                    <?php if($total_money > 0){ ?>
                        <a href="delivery.php"><button>THANH TOÁN</button></a>
                    <?php } ?>
                </div>
                
                <div class="cart-content-right-dangnhap">
                    <p>TÀI KHOẢN WN </p> <br>
                    <p>Hãy <a href="">Đăng nhập</a> tài khoản của bạn để tích điểm thành viên</p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>