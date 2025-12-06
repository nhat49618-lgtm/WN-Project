<?php
include '../connect.php'; 

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $quantity = $_POST['quantity']; 
    $origin = $_POST['origin'];     
    $desc = $_POST['description'];
    $category_id = $_POST['category_id'];

    $target_dir = "../images/"; 
    if(isset($_FILES["image"]["name"]) && $_FILES["image"]["name"] != "") {
        $image_name = basename($_FILES["image"]["name"]);
        $target_file = $target_dir . $image_name;
        
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            $image_db = "images/" . $image_name;

            $sql = "INSERT INTO products (name, price, quantity, origin, image, description, category_id) 
                    VALUES ('$name', '$price', '$quantity', '$origin', '$image_db', '$desc', '$category_id')";
            
            if ($conn->query($sql) === TRUE) {
                echo "<script>alert('Thêm sản phẩm thành công!');</script>";
            } else {
                echo "Lỗi SQL: " . $conn->error;
            }
        } else {
            echo "<script>alert('Lỗi upload ảnh! Kiểm tra lại thư mục images');</script>";
        }
    } else {
        echo "<script>alert('Vui lòng chọn hình ảnh!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin - Thêm sản phẩm</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input, textarea, select { width: 100%; padding: 8px; max-width: 500px; border: 1px solid #ccc; border-radius: 4px;}
        button { padding: 10px 20px; background: black; color: white; border: none; cursor: pointer; }
        button:hover { background: #333; }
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

    <h2>THÊM SẢN PHẨM MỚI</h2>

    <form action="" method="POST" enctype="multipart/form-data">
        <div class="form-group">
            <label>Tên sản phẩm:</label>
            <input type="text" name="name" required>
        </div>
        
        <div class="form-group">
    <label>Danh mục:</label>
    <select name="category_id" required>
        <option value="">-- Chọn danh mục --</option>
        <?php
        $sql_cat = "SELECT * FROM categories";
        $result_cat = $conn->query($sql_cat);
        
        if ($result_cat->num_rows > 0) {
            while($row_cat = $result_cat->fetch_assoc()) {
                echo '<option value="'.$row_cat['id'].'">'.$row_cat['name'].'</option>';
            }
        }
        ?>
    </select>
</div>

        <div class="form-group">
            <label>Giá tiền:</label>
            <input type="number" name="price" required>
        </div>
        
        <div class="form-group">
            <label>Số lượng kho:</label>
            <input type="number" name="quantity" value="100" min="1" required>
        </div>

        <div class="form-group">
            <label>Xuất xứ:</label>
            <input type="text" name="origin" placeholder="VD: Việt Nam" required>
        </div>

        <div class="form-group">
            <label>Hình ảnh:</label>
            <input type="file" name="image" required>
        </div>

        <div class="form-group">
            <label>Mô tả:</label>
            <textarea name="description" rows="5"></textarea>
        </div>

        <button type="submit">THÊM SẢN PHẨM</button>
    </form>
</body>
</html>