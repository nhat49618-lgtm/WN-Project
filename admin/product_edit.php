<?php
include '../connect.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "SELECT * FROM products WHERE id = $id";
    $result = $conn->query($sql);
    $row = $result->fetch_assoc();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];
    $origin = $_POST['origin'];
    $desc = $_POST['description'];
    $category_id = $_POST['category_id'];
    
    $image_db = $row['image'];

    if (isset($_FILES["image"]["name"]) && $_FILES["image"]["name"] != "") {
        $target_dir = "../images/";
        $image_name = basename($_FILES["image"]["name"]);
        $target_file = $target_dir . $image_name;
        move_uploaded_file($_FILES["image"]["tmp_name"], $target_file);
        $image_db = "images/" . $image_name; 
    }

    $sql_update = "UPDATE products SET 
                   name='$name', 
                   price='$price', 
                   quantity='$quantity', 
                   origin='$origin', 
                   description='$desc', 
                   category_id='$category_id',
                   image='$image_db' 
                   WHERE id=$id";

    if ($conn->query($sql_update) === TRUE) {
        echo "<script>alert('Cập nhật thành công!'); window.location.href='product_list.php';</script>";
    } else {
        echo "Lỗi: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin - Sửa sản phẩm</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input, textarea, select { width: 100%; padding: 8px; max-width: 500px; border: 1px solid #ccc; }
        button { padding: 10px 20px; background: blue; color: white; border: none; cursor: pointer; }
        .menu { margin-bottom: 20px; border-bottom: 1px solid #ccc; padding-bottom: 10px; }
        .menu a { margin-right: 20px; text-decoration: none; color: blue; font-weight: bold; }
    </style>
</head>
<body>
    <div class="menu">
        <a href="product_list.php">Quay lại danh sách</a>
    </div>

    <h2>SỬA SẢN PHẨM: <?php echo $row['name']; ?></h2>

    <form action="" method="POST" enctype="multipart/form-data">
        <div class="form-group">
            <label>Tên sản phẩm:</label>
            <input type="text" name="name" value="<?php echo $row['name']; ?>" required>
        </div>
        
        <div class="form-group">
            <label>Danh mục:</label>
            <select name="category_id">
                <option value="1" <?php if($row['category_id']==1) echo 'selected'; ?>>Nam</option>
                <option value="2" <?php if($row['category_id']==2) echo 'selected'; ?>>Nữ</option>
                <option value="3" <?php if($row['category_id']==3) echo 'selected'; ?>>Phụ kiện</option>
            </select>
        </div>

        <div class="form-group">
            <label>Giá tiền:</label>
            <input type="number" name="price" value="<?php echo $row['price']; ?>" required>
        </div>
        
        <div class="form-group">
            <label>Số lượng kho:</label>
            <input type="number" name="quantity" value="<?php echo $row['quantity']; ?>" min="0" required>
        </div>

        <div class="form-group">
            <label>Xuất xứ:</label>
            <input type="text" name="origin" value="<?php echo $row['origin']; ?>" required>
        </div>

        <div class="form-group">
            <label>Hình ảnh (Để trống nếu không muốn thay đổi):</label>
            <input type="file" name="image">
            <br>
            <img src="../<?php echo $row['image']; ?>" width="100" style="margin-top:10px;">
        </div>

        <div class="form-group">
            <label>Mô tả:</label>
            <textarea name="description" rows="5"><?php echo $row['description']; ?></textarea>
        </div>

        <button type="submit">CẬP NHẬT SẢN PHẨM</button>
    </form>
</body>
</html>