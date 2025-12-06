<?php
include 'connect.php';
include 'header.php';

$id = isset($_GET['id']) ? $_GET['id'] : 0;

$sql = "SELECT * FROM products WHERE id = $id";
$result = $conn->query($sql);
$product = $result->fetch_assoc();

if(!$product){
    echo "<h2 style='text-align:center; padding:50px; color:red;'>Sản phẩm không tồn tại!</h2>";
    include 'footer.php';
    exit;
}
?>

<section class="product">
    <div class="container">
        <div class="product-top">
            <p>Trang chủ</p> <span>&#10230;</span> <p>Sản phẩm</p> <span>&#10230;</span><p><?php echo $product['name']; ?></p>
        </div>
        
        <div class="product-content">
            <div class="product-content-left">
                <div class="product-content-left-img">
                    <img src="<?php echo $product['image']; ?>" alt="">
                </div>
            </div>

            <div class="product-content-right">
                <div class="product-content-right-product-name">
                    <h1><?php echo $product['name']; ?></h1>
                    <p>MSP: <?php echo $product['id']; ?></p>
                </div>
                <div class="product-content-right-product-price">
                    <p><?php echo number_format($product['price'], 0, ',', '.'); ?><sup>đ</sup></p>
                </div>
                
                <?php 
                if ($product['quantity'] > 0) { 
                ?>
                <form action="cart.php" method="POST">
                <input type="hidden" name="id" value="<?php echo $product['id']; ?>">
                <input type="hidden" name="action" value="add">

                <div class="product-content-right-product-color">
                    <p><span style="font-weight: bold;">Màu Sắc</span>: Xanh Jean <span style="color: red;">*</span></p>
                    <div class="product-content-right-product-color-img">
                        <img style="width: 50px; height:50px; border-radius: 50%;" src="images/anhmau1.jpg" alt="">
                    </div>
                </div>
        
                <div class="product-content-right-product-size">
                    <p style="font-weight: bold;">Size: </p>
                    <div class="size">
                        <span>S</span><span>M</span><span>L</span><span>XL</span><span>XXL</span>
                    </div>
                </div>

                <div class="product-content-right-product-quantity">
                    <p style="font-weight: bold;">Số lượng: </p>
                    <input type="number" name="quantity" min="1" max="<?php echo $product['quantity']; ?>" value="1">
            
                    <p style="font-size:14px; color:#555; margin-left:10px;">
                        (Còn <?php echo $product['quantity']; ?> sản phẩm)
                    </p>
                </div>  
        
                <div class="product-content-right-product-button">
                    <button type="submit"><i class="ri-shopping-basket-2-line"></i><p>MUA HÀNG</p></button>
                    <button type="button"><p>TÌM TẠI CỬA HÀNG</p></button>
                </div>
            </form>

        <?php 
        } else { 
        ?>
            <div style="border: 1px dashed red; padding: 20px; margin: 20px 0; text-align: center; background-color: #fff5f5;">
                <h3 style="color: red; margin-bottom: 10px;">SẢN PHẨM TẠM HẾT HÀNG</h3>
                <p>Hiện tại sản phẩm này đã được bán hết. Vui lòng quay lại sau hoặc chọn sản phẩm khác.</p>
            </div>

        <?php 
        } 
        ?>
                <div class="product-content-right-product-icon">
                    <div class="product-content-right-product-icon-item">
                        <i class="ri-phone-fill"></i> <p>Hotline</p>
                    </div>
                    <div class="product-content-right-product-icon-item">
                        <i class="ri-chat-1-fill"></i>  <p>Chat</p>
                    </div>
                    <div class="product-content-right-product-icon-item">
                        <i class="ri-mail-fill"></i> <p>Mail</p>
                    </div>
                </div>

                <div class="product-content-right-bottom">
                    <div class="product-content-right-bottom-top"> &#8744; </div>
                    <div class="product-content-right-bottom-content-big">
                        <div class="product-content-right-bottom-content-title">
                            <div class="product-content-right-bottom-content-title-item chitiet">
                                <p>Chi tiết</p>
                            </div>
                            <div class="product-content-right-bottom-content-title-item thongtin">
                                <p>Thông tin</p>              
                            </div>
                            <div class="product-content-right-bottom-content-title-item">
                                <p>Tham khảo size</p>
                            </div>                                                       
                        </div>
                        <div class="product-content-right-bottom-content">
                            <div class="product-content-right-bottom-content-chitiet">
                                <?php echo $product['description']; ?>
                            </div>
                            <div class="product-content-right-bottom-content-thongtin">
                                <?php echo $product['origin']; ?> <br><br>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="container">
    <section class="product-related">
        <div class="product-related-title">
            <p>SẢN PHẨM LIÊN QUAN</p>
        </div>
        <div class="product-related-content row">
             <div class="product-related-item">
                <img src="images/anhsp2.png" alt="">
                <h1>QUẦN NAM KAKI</h1>
                <p>159.000<sup>đ</sup></p>
            </div>
            <div class="product-related-item">
                <img src="images/anhsp3.png" alt="">
                <h1>QUẦN NAM JEAN</h1>
                <p>169.000<sup>đ</sup></p>
            </div>
             <div class="product-related-item">
                <img src="images/anhsp4.png" alt="">
                <h1>QUẦN TÂY ÂU</h1>
                <p>179.000<sup>đ</sup></p>
            </div>
             <div class="product-related-item">
                <img src="images/anhsp5.png" alt="">
                <h1>QUẦN SHORT</h1>
                <p>129.000<sup>đ</sup></p>
            </div>
        </div>
    </section>
</div>

<script>
    const thongtin = document.querySelector(".thongtin")
    const chitiet = document.querySelector(".chitiet")
    if(thongtin){
        thongtin.addEventListener("click", function(){
            document.querySelector(".product-content-right-bottom-content-chitiet").style.display ="none"
            document.querySelector(".product-content-right-bottom-content-thongtin").style.display ="block"
        })
    }
    if(chitiet){
        chitiet.addEventListener("click", function(){
            document.querySelector(".product-content-right-bottom-content-chitiet").style.display ="block"
            document.querySelector(".product-content-right-bottom-content-thongtin").style.display ="none"
        })
    }
    const butTon = document.querySelector(".product-content-right-bottom-top")
    if(butTon){
        butTon.addEventListener("click", function(){
            document.querySelector(".product-content-right-bottom-content-big").classList.toggle("activeB")
        })
    }
</script>

<?php include 'footer.php'; ?>