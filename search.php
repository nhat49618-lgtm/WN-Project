<?php
include 'connect.php';
include 'header.php';

$keyword = isset($_GET['keyword']) ? $_GET['keyword'] : '';

$sql = "SELECT * FROM products WHERE name LIKE '%$keyword%'";
$result = $conn->query($sql);
?>

<section class="category">
    <div class="container">
        <div class="category-top row">
            <p>Trang chủ</p> <span>&#10230;</span> <p>Tìm kiếm</p> <span>&#10230;</span><p>Từ khóa: "<?php echo $keyword; ?>"</p>
        </div>
    </div>
    
    <div class="container">
        <div class="row">
            <div class="category-right row">
                <div class="category-right-top-item">
                    <p>KẾT QUẢ TÌM KIẾM</p>
                </div>
            </div>
        </div>
        
        <div class="category-right-content row">
            <?php
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
            ?>
                <div class="category-right-content-item">
                    <a href="product.php?id=<?php echo $row['id']; ?>">
                        <img src="<?php echo $row['image']; ?>" alt="">
                        <h1><?php echo $row['name']; ?></h1>
                        <p><?php echo number_format($row['price'], 0, ',', '.'); ?><sup>đ</sup></p>
                    </a>
                </div>
            <?php 
                }
            } else {
                echo "<div style='width:100%; text-align:center; padding:50px;'>";
                echo "<h3>Không tìm thấy sản phẩm nào khớp với từ khóa: <span style='color:red'>'$keyword'</span></h3>";
                echo "<p>Vui lòng thử từ khóa khác (Ví dụ: Quần, Áo, Kaki...)</p>";
                echo "</div>";
            }
            ?>
        </div>     
    </div>
</section>

<?php include 'footer.php'; ?>