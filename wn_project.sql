-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th12 06, 2025 lúc 01:57 PM
-- Phiên bản máy phục vụ: 10.4.32-MariaDB
-- Phiên bản PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `wn_project`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `categories`
--

INSERT INTO `categories` (`id`, `name`) VALUES
(1, 'sản phẩm\r\n'),
(4, 'Áo'),
(5, 'Quần'),
(6, 'Đồ lót'),
(7, 'Phụ kiện');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `customer_name` varchar(255) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `total_money` decimal(10,0) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `orders`
--

INSERT INTO `orders` (`id`, `customer_name`, `phone`, `address`, `total_money`, `created_at`) VALUES
(1, 'nhật', '0866455150', '11 nguyễn phúc lan, phú xuân, huế', 755000, '2025-11-30 17:56:17'),
(2, 'nhật', '0866455150', '11 nguyễn phúc lan, phú xuân, huế', 487000, '2025-11-30 18:03:00'),
(3, 'nhật', '0866455150', '11 nguyễn phúc lan, phú xuân, huế', 487000, '2025-12-01 11:10:45'),
(4, 'nhật', '0866455150', '11 nguyễn phúc lan, phú xuân, huế', 149000, '2025-12-01 12:02:34'),
(5, 'nhật', '0866455150', '11 nguyễn phúc lan, phú xuân, huế', 14900000, '2025-12-01 12:09:43'),
(6, 'nhật', '0866455150', '11 nguyễn phúc lan, phú xuân, huế', 14900000, '2025-12-01 14:00:44'),
(7, 'nhật', '0866455150', '11 nguyễn phúc lan, phú xuân, huế', 467000, '2025-12-01 14:12:23'),
(8, 'nhật', '0866455150', '11 nguyễn phúc lan, phú xuân, huế', 169000, '2025-12-01 14:12:49'),
(9, 'nhật', '0866455150', '11 nguyễn phúc lan, phú xuân, huế', 169000, '2025-12-01 14:17:24'),
(10, 'nhật', '0866455150', '11 nguyễn phúc lan, phú xuân, huế', 149000, '2025-12-02 20:44:35'),
(11, 'nhật', '0866455150', '11 nguyễn phúc lan, phú xuân, huế', 149000, '2025-12-02 22:39:54'),
(12, 'nhật', '0866455150', '11 nguyễn phúc lan, phú xuân, huế', 20000, '2025-12-03 05:54:52');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `order_details`
--

CREATE TABLE `order_details` (
  `id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL,
  `price` decimal(10,0) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `order_details`
--

INSERT INTO `order_details` (`id`, `order_id`, `product_id`, `quantity`, `price`) VALUES
(1, 1, 1, 4, 149000),
(2, 1, 2, 1, 159000),
(3, 2, 2, 2, 159000),
(4, 2, 3, 1, 169000),
(5, 3, 2, 2, 159000),
(6, 3, 3, 1, 169000),
(7, 4, 5, 1, 149000),
(8, 5, 6, 100, 149000),
(9, 6, 6, 100, 149000),
(10, 7, 6, 2, 149000),
(11, 7, 3, 1, 169000),
(12, 8, 3, 1, 169000),
(13, 9, 3, 1, 169000),
(14, 10, 5, 1, 149000),
(15, 11, 6, 1, 149000),
(16, 12, 7, 1, 20000);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `price` decimal(10,0) NOT NULL,
  `quantity` int(11) DEFAULT 100,
  `origin` varchar(255) DEFAULT 'Việt Nam',
  `image` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `products`
--

INSERT INTO `products` (`id`, `category_id`, `name`, `price`, `quantity`, `origin`, `image`, `description`) VALUES
(1, 1, 'QUẦN NAM PHONG CÁCH', 149000, 100, 'Việt Nam', 'images/anhsp1.png', 'Chất liệu thoáng mát'),
(2, 1, 'QUẦN NAM KAKI', 159000, 100, 'Việt Nam', 'images/anhsp2.png', 'Vải Kaki co giãn'),
(3, 1, 'QUẦN NAM JEAN', 169000, 0, 'Việt Nam', 'images/anhsp3.png', 'Jean wash màu cực đẹp'),
(4, 1, 'QUẦN TÂY ÂU', 179000, 100, 'Việt Nam', 'images/anhsp4.png', 'Lịch lãm sang trọng'),
(5, 1, 'áo phong cách', 149000, 99, 'Việt Nam', 'images/anhsp8.png', 'áo siêu cấp đẹp zai'),
(6, 1, 'áo phong cách', 149000, 99, 'hàn quốc', 'images/anhsp6.png', 'áo ngon hơn ny của bạn'),
(7, 1, 'phụ kiện chất', 20000, 19, 'việt nam', 'images/anhsp8.png', 'quần siêu đẹp chai');

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `order_details`
--
ALTER TABLE `order_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Chỉ mục cho bảng `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT cho bảng `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT cho bảng `order_details`
--
ALTER TABLE `order_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT cho bảng `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Các ràng buộc cho các bảng đã đổ
--

--
-- Các ràng buộc cho bảng `order_details`
--
ALTER TABLE `order_details`
  ADD CONSTRAINT `order_details_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`),
  ADD CONSTRAINT `order_details_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);

--
-- Các ràng buộc cho bảng `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
