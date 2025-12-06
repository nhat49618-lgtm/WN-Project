<<?php
include 'connect.php';
include 'header.php';

if (isset($_GET['id'])) {
    $category_id = $_GET['id'];
    
    $sql_cat = "SELECT name FROM categories WHERE id = $category_id";
    $res_cat = $conn->query($sql_cat);
    $row_cat = $res_cat->fetch_assoc();
    $title_page = isset($row_cat['name']) ? $row_cat['name'] : "Danh mục";
    
    $sql = "SELECT * FROM products WHERE category_id = $category_id";

} else {
    $title_page = "Tất cả sản phẩm";
    
    $sql = "SELECT * FROM products ORDER BY id DESC"; 
}

$result = $conn->query($sql);
?>

<section class="category">
    <div class="container">
        <div class="category-top row">
            <p>Trang chủ</p> <span>&#10230;</span> <p>Sản phẩm</p> <span>&#10230;</span>
            <p style="font-weight:bold; color:black;"><?php echo $title_page; ?></p>
        </div>
    </div>
    
    <div class="container">
        <div class="row">
            <div class="category-right row">
                <div class="category-right-top-item">
                    <p><?php echo strtoupper($title_page); ?></p>
                </div>
                <div class="category-right-top-item">
                    <select name="" id="">
                        <option value="">Sắp xếp</option>
                        <option value="">Giá cao đến thấp</option>
                        <option value="">Giá thấp đến cao</option>
                    </select>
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
                echo "<p style='padding:30px; width:100%; text-align:center;'>Chưa có sản phẩm nào.</p>";
            }
            ?>
        </div>     
        
        <div class="category-right-bottom row">
            <div class="category-right-bottom-items">
                <p>Hiển thị tất cả <?php echo $result->num_rows; ?> sản phẩm</p>
            </div>
            <div class="category-right-bottom-items">
                <p><span>&#171;</span>1 2 3<span>&#187;</span>Trang cuối</p>
            </div>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>