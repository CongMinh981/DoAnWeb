-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th9 24, 2025 lúc 04:34 PM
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
-- Cơ sở dữ liệu: `web_caycanh`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `categories`
--

INSERT INTO `categories` (`id`, `name`) VALUES
(1, 'Cây phong thủy'),
(2, 'Cây để bàn'),
(3, 'Cây nội thất'),
(4, 'Bonsai'),
(5, 'Cây Ăn Quả');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `order_date` datetime DEFAULT current_timestamp(),
  `total` decimal(10,2) DEFAULT NULL,
  `status` varchar(50) DEFAULT 'Chờ xử lý'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `order_date`, `total`, `status`) VALUES
(2, 3, '2025-09-11 14:45:00', 600000.00, 'Đang xử lý'),
(3, 4, '2025-09-12 09:15:00', 250000.00, 'shipping'),
(5, 7, '0000-00-00 00:00:00', 120000.00, '0');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `order_details`
--

CREATE TABLE `order_details` (
  `id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `order_details`
--

INSERT INTO `order_details` (`id`, `order_id`, `product_id`, `quantity`, `price`) VALUES
(4, 2, 8, 1, 450000.00),
(5, 2, 10, 1, 150000.00),
(6, 3, 5, 2, 125000.00);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `quantity`) VALUES
(1, 5, 1, 1);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `order_status_history`
--

CREATE TABLE `order_status_history` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `old_status` varchar(50) DEFAULT NULL,
  `new_status` varchar(50) DEFAULT NULL,
  `changed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(200) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `category_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `products`
--

INSERT INTO `products` (`id`, `name`, `price`, `description`, `image`, `category_id`) VALUES
(1, 'Cây Lưỡi Hổ', 120000.00, 'Thanh lọc không khí, dễ chăm sóc', 'luoiho.jpg', 2),
(2, 'Cây Kim Ngân', 250000.00, 'Mang ý nghĩa tài lộc, phong thủy tốt', 'kimngan.jpg', 1),
(3, 'Cây Trầu Bà', 150000.00, 'Dễ trồng, xanh tốt quanh năm', 'trauba.jpg', 1),
(5, 'Cây Xương Rồng', 60000.00, 'Sống khỏe trong điều kiện khắc nghiệt', 'xuongrong.jpg', 2),
(6, 'Cây Phát Tài', 300000.00, 'Mang lại may mắn cho gia chủ', 'phattai.jpg', 1),
(7, 'Cây Lan Ý', 180000.00, 'Hoa trắng tinh khiết, lọc khí độc', 'lanyi.jpg', 3),
(8, 'Cây Bàng Singapore', 450000.00, 'Cây nội thất sang trọng', 'bang_singapore.jpg', 3),
(9, 'Cây Vạn Niên Thanh', 200000.00, 'Ý nghĩa sống lâu, khỏe mạnh', 'vannienthanh.jpg', 3),
(10, 'Cây Ngọc Ngân', 130000.00, 'Mang lại sự may mắn trong tình duyên', 'ngocngan.jpg', 2),
(11, 'Cây Trúc Nhật', 90000.00, 'Nhỏ gọn, thích hợp bàn làm việc', 'trucnhat.jpg', 2),
(12, 'Cây Cau Tiểu Trâm', 110000.00, 'Tốt cho môi trường văn phòng', 'cautieutram.jpg', 2),
(13, 'Cây Cọ Nhật', 160000.00, 'Trang trí nhà cửa, lọc bụi bẩn', 'co_nhat.jpg', 3),
(14, 'Cây Sung Mỹ', 270000.00, 'Tượng trưng cho sự sung túc', 'sungmy.jpg', 1),
(15, 'Cây Bonsai Sam Núi', 500000.00, 'Thể hiện đẳng cấp nghệ thuật bonsai', 'bonsai_sam_nui.jpg', 4),
(16, 'Cây Bưởi Cảnh Mini', 350000.00, 'Trưng Tết, ý nghĩa sung túc', 'buoicanh.jpg', 1),
(17, 'Cây Mai Chiếu Thủy', 400000.00, 'Biểu tượng cho sự bền vững', 'maichieuthuy.jpg', 4),
(18, 'Cây Tùng La Hán', 600000.00, 'Cây quý, hợp phong thủy', 'tunglahan.jpg', 4),
(19, 'Cây Hồng Môn', 220000.00, 'Hoa đỏ tượng trưng cho tình yêu', 'hongmon.jpg', 3),
(20, 'Cây Dừa Cảnh', 320000.00, 'Mang lại không gian xanh mát', 'duacanh.jpg', 3),
(21, 'Cây Măng Tây', 500000.21, 'Thêm Điểm Nhấn Cho Ngôi Nhà Bạn', '1758552571_mangtay.jpg', 4),
(22, 'Cây Sen Đá', 200000.04, 'Biểu Tượng Cho Tình Yêu Vĩnh Cửu', '1758552846_senda.jpg', 4);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `fullname` varchar(150) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `fullname`, `email`) VALUES
(3, 'tranthi', 'tranthi', 'Trần Thị B', 'thib@example.com'),
(4, 'lecongminh', 'congminh', 'Lê Công Minh', 'minhc@example.com'),
(6, 'vuonghong', '$2y$10$nhAxy6wTKSTH7.JcHls16OqcA2G82pceZK3uRY87Mlyz1ZO2sxP9e', 'Vương Hồng', 'hong@gmail.com'),
(7, 'minh', '$2y$10$U1Ugb89GNdZMO888Lx7ke.oYmUsT7R40nFIcYCRhgtYci1ndyxq2e', 'LÊ CÔNG MINH', 'cminh857@gmail.com'),
(8, 'admin', '$2y$10$Vi2PCKbfe.Mu2h69CyH4ReJJkK3ciieNUCnf3IvHy0IRdc8IBj1gG', 'Lê Công Minh', 'cminh857@gmail.com'),
(9, 'tkon', '$2y$10$gPX/4N3RcqNwr2zs/haVaOCe96c/zXBrhebWyeI8b2EXxoReh3hCu', 'Anh Tuấn', 'cminh857@gmail.com'),
(10, 'toc', '$2y$10$Q3EgBrVy5rzQsDi.9cSl3e5CKubjzOc4r0PEJqI8Xp6XZuFAnRdn2', 'Tóc', 'cminh857@gmail.com');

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
  ADD PRIMARY KEY (`id`),
  ADD KEY `orders_ibfk_1` (`user_id`);

--
-- Chỉ mục cho bảng `order_details`
--
ALTER TABLE `order_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`),
  ADD KEY `order_details_ibfk_1` (`order_id`);

--
-- Chỉ mục cho bảng `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`);

--
-- Chỉ mục cho bảng `order_status_history`
--
ALTER TABLE `order_status_history`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`);

--
-- Chỉ mục cho bảng `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`);

--
-- Chỉ mục cho bảng `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT cho bảng `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT cho bảng `order_details`
--
ALTER TABLE `order_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT cho bảng `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT cho bảng `order_status_history`
--
ALTER TABLE `order_status_history`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT cho bảng `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Các ràng buộc cho các bảng đã đổ
--

--
-- Các ràng buộc cho bảng `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `order_details`
--
ALTER TABLE `order_details`
  ADD CONSTRAINT `order_details_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_details_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);

--
-- Các ràng buộc cho bảng `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`);

--
-- Các ràng buộc cho bảng `order_status_history`
--
ALTER TABLE `order_status_history`
  ADD CONSTRAINT `order_status_history_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`);

--
-- Các ràng buộc cho bảng `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
