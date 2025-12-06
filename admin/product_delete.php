<?php
include '../connect.php';

// Kiểm tra xem có ID được gửi lên không
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // --- BƯỚC 1: XÓA ẢNH CŨ (Tùy chọn - để dọn dẹp server) ---
    // Lấy đường dẫn ảnh hiện tại để xóa file khỏi thư mục images
    $sql_get_img = "SELECT image FROM products WHERE id = $id";
    $result = $conn->query($sql_get_img);
    
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $image_path = "../" . $row['image'];
        
        // Kiểm tra nếu file tồn tại thì xóa
        if (file_exists($image_path)) {
            unlink($image_path); 
        }
    }

    // --- BƯỚC 2: XÓA DỮ LIỆU TRONG DATABASE ---
    $sql = "DELETE FROM products WHERE id = $id";

    // Thực hiện lệnh
    if ($conn->query($sql) === TRUE) {
        // Nếu thành công, quay về trang danh sách
        echo "<script>
                alert('Đã xóa sản phẩm thành công!');
                window.location.href = 'product_list.php';
              </script>";
    } else {
        // Nếu lỗi (Thường do sản phẩm này đã có trong đơn hàng cũ)
        // MySQL sẽ chặn không cho xóa để bảo toàn lịch sử đơn hàng
        echo "<script>
                alert('LỖI: Không thể xóa sản phẩm này vì đã có khách hàng mua nó trong quá khứ! (Ràng buộc khóa ngoại)');
                window.location.href = 'product_list.php';
              </script>";
    }

} else {
    // Nếu không có ID thì đá về trang danh sách
    header("Location: product_list.php");
}
?>