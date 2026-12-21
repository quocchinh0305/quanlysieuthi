CREATE DATABASE  IF NOT EXISTS `quanlysieuthi` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `quanlysieuthi`;
-- MySQL dump 10.13  Distrib 8.0.19, for Win64 (x86_64)
--
-- Host: localhost    Database: quanlysieuthi
-- ------------------------------------------------------
-- Server version	8.0.19

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `calamviec`
--

DROP TABLE IF EXISTS `calamviec`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `calamviec` (
  `id` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `tenca` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `giobatdau` time NOT NULL,
  `gioketthuc` time NOT NULL,
  `mota` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `calamviec`
--

LOCK TABLES `calamviec` WRITE;
/*!40000 ALTER TABLE `calamviec` DISABLE KEYS */;
INSERT INTO `calamviec` VALUES ('CA01','Ca sáng','06:00:00','14:00:00','Nhận hàng tươi sống buổi sáng, sắp xếp quầy kệ và bán hàng'),('CA02','Ca chiều','14:00:00','22:00:00','Bán hàng, kiểm kê hàng cận date cuối ngày và đóng cửa'),('CA03','Ca hành chính','08:00:00','17:00:00','Dành cho nhân viên kho và quản lý');
/*!40000 ALTER TABLE `calamviec` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cau_hinh_thanh_vien`
--

DROP TABLE IF EXISTS `cau_hinh_thanh_vien`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cau_hinh_thanh_vien` (
  `hangthanhvien` enum('Dong','Bac','Vang','KimCuong') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `diem_nang_hang` int NOT NULL DEFAULT '0',
  `phan_tram_giam` decimal(5,2) NOT NULL DEFAULT '0.00',
  PRIMARY KEY (`hangthanhvien`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cau_hinh_thanh_vien`
--

LOCK TABLES `cau_hinh_thanh_vien` WRITE;
/*!40000 ALTER TABLE `cau_hinh_thanh_vien` DISABLE KEYS */;
INSERT INTO `cau_hinh_thanh_vien` VALUES ('Dong',0,2.00),('Bac',500,5.00),('Vang',1500,7.00),('KimCuong',3000,10.00);
/*!40000 ALTER TABLE `cau_hinh_thanh_vien` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `chitietphieunhap`
--

DROP TABLE IF EXISTS `chitietphieunhap`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `chitietphieunhap` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_phieu` int NOT NULL,
  `id_sp` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `soluongnhap` int NOT NULL,
  `gianhap` decimal(12,2) NOT NULL,
  `hsd` date NOT NULL,
  PRIMARY KEY (`id`),
  KEY `id_phieu` (`id_phieu`),
  KEY `id_sp` (`id_sp`),
  CONSTRAINT `chitietphieunhap_ibfk_1` FOREIGN KEY (`id_phieu`) REFERENCES `phieunhap` (`id`) ON DELETE CASCADE,
  CONSTRAINT `chitietphieunhap_ibfk_2` FOREIGN KEY (`id_sp`) REFERENCES `sanpham` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=65 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `chitietphieunhap`
--

LOCK TABLES `chitietphieunhap` WRITE;
/*!40000 ALTER TABLE `chitietphieunhap` DISABLE KEYS */;
INSERT INTO `chitietphieunhap` VALUES (5,1,'SP201',30,64400.00,'2027-06-30'),(6,1,'SP202',30,59500.00,'2027-06-30'),(7,1,'SP203',30,73500.00,'2027-06-30'),(8,1,'SP204',30,87500.00,'2027-06-30'),(9,1,'SP205',30,101500.00,'2027-06-30'),(10,1,'SP206',30,66500.00,'2027-06-30'),(11,1,'SP207',30,40600.00,'2027-06-30'),(12,1,'SP208',30,31500.00,'2027-06-30'),(13,1,'SP209',30,43400.00,'2027-06-30'),(14,1,'SP210',30,101500.00,'2027-06-30'),(15,1,'SP211',30,68600.00,'2027-06-30'),(16,1,'SP212',30,80500.00,'2027-06-30'),(17,1,'SP213',30,23800.00,'2027-06-30'),(18,1,'SP214',30,25200.00,'2027-06-30'),(19,1,'SP215',30,17500.00,'2027-06-30'),(20,2,'SP216',30,5600.00,'2027-06-30'),(21,2,'SP217',30,10500.00,'2027-06-30'),(22,2,'SP218',30,15400.00,'2027-06-30'),(23,2,'SP219',30,15400.00,'2027-06-30'),(24,2,'SP220',30,17500.00,'2027-06-30'),(25,2,'SP221',30,12600.00,'2027-06-30'),(26,2,'SP222',30,13300.00,'2027-06-30'),(27,2,'SP223',30,11200.00,'2027-06-30'),(28,2,'SP224',30,14700.00,'2027-06-30'),(29,2,'SP225',30,45500.00,'2027-06-30'),(30,2,'SP226',30,19600.00,'2027-06-30'),(31,2,'SP227',30,24500.00,'2027-06-30'),(32,3,'SP228',30,36400.00,'2027-06-30'),(33,3,'SP229',30,40600.00,'2027-06-30'),(34,3,'SP230',30,50400.00,'2027-06-30'),(35,3,'SP231',30,33600.00,'2027-06-30'),(36,3,'SP232',30,87500.00,'2027-06-30'),(37,3,'SP233',30,22400.00,'2027-06-30'),(38,3,'SP234',30,26600.00,'2027-06-30'),(39,3,'SP235',30,25200.00,'2027-06-30'),(40,3,'SP236',30,4200.00,'2027-06-30'),(41,4,'SP237',30,25200.00,'2027-06-30'),(42,4,'SP238',30,24500.00,'2027-06-30'),(43,4,'SP239',30,26600.00,'2027-06-30'),(44,4,'SP240',30,20300.00,'2027-06-30'),(45,4,'SP241',30,18900.00,'2027-06-30'),(46,4,'SP242',30,22400.00,'2027-06-30'),(47,4,'SP243',30,17500.00,'2027-06-30'),(48,4,'SP244',30,23800.00,'2027-06-30'),(49,4,'SP245',30,31500.00,'2027-06-30'),(50,3,'SP246',30,82600.00,'2027-06-30'),(51,3,'SP247',30,161000.00,'2027-06-30'),(52,3,'SP248',30,66500.00,'2027-06-30'),(53,3,'SP249',30,94500.00,'2027-06-30'),(54,3,'SP250',30,8400.00,'2027-06-30'),(55,3,'SP251',30,31500.00,'2027-06-30'),(56,3,'SP252',30,16800.00,'2027-06-30'),(57,3,'SP253',30,12600.00,'2027-06-30'),(58,3,'SP254',30,5600.00,'2027-06-30'),(60,6,'SP201',20,64400.00,'2026-11-18'),(61,7,'SP201',20,25000.00,'2026-11-25'),(62,7,'SP201',30,25000.00,'2026-11-26'),(63,8,'SP201',1,25000.00,'2026-11-15'),(64,12,'SP201',10,65000.00,'2026-11-30');
/*!40000 ALTER TABLE `chitietphieunhap` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `chitietphieuxuat`
--

DROP TABLE IF EXISTS `chitietphieuxuat`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `chitietphieuxuat` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_phieu` int NOT NULL,
  `id_lo` int NOT NULL,
  `soluongxuat` int NOT NULL,
  `lydo` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `vi_tri_xuat` enum('kho','quay') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'kho',
  PRIMARY KEY (`id`),
  KEY `id_phieu` (`id_phieu`),
  KEY `id_lo` (`id_lo`),
  CONSTRAINT `chitietphieuxuat_ibfk_1` FOREIGN KEY (`id_phieu`) REFERENCES `phieuxuat` (`id`) ON DELETE CASCADE,
  CONSTRAINT `chitietphieuxuat_ibfk_2` FOREIGN KEY (`id_lo`) REFERENCES `kho_hang` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `chitietphieuxuat`
--

LOCK TABLES `chitietphieuxuat` WRITE;
/*!40000 ALTER TABLE `chitietphieuxuat` DISABLE KEYS */;
INSERT INTO `chitietphieuxuat` VALUES (3,3,64,10,'Xuất lên kệ','kho'),(4,5,64,9,'','kho'),(5,6,65,12,'','kho'),(6,7,66,10,'','kho'),(7,8,65,1,'Xuất lên kệ','kho'),(8,9,68,1,'Xuất lên kệ','kho');
/*!40000 ALTER TABLE `chitietphieuxuat` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `danhmucsanpham`
--

DROP TABLE IF EXISTS `danhmucsanpham`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `danhmucsanpham` (
  `id` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `tendanhmuc` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `mota` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `danhmucsanpham`
--

LOCK TABLES `danhmucsanpham` WRITE;
/*!40000 ALTER TABLE `danhmucsanpham` DISABLE KEYS */;
INSERT INTO `danhmucsanpham` VALUES ('DM01','Thịt, cá, trứng, hải sản','Thực phẩm tươi sống nhập mới mỗi ngày, đạt chuẩn an toàn vệ sinh'),('DM01_1','Thịt heo','Các loại thịt heo tươi sạch'),('DM01_2','Thịt bò','Thịt bò nhập khẩu và nội địa'),('DM01_3','Thịt gà, vịt','Thịt gia cầm tươi ngon'),('DM01_4','Cá, hải sản','Hải sản tươi sống và đông lạnh'),('DM01_5','Trứng gà, vịt, cút','Các loại trứng sạch'),('DM02','Rau, củ, nấm, trái cây','Rau củ sạch chuẩn VietGAP từ nông trại Đà Lạt'),('DM02_1','Rau xanh các loại','Rau ăn lá VietGAP'),('DM02_2','Củ và quả tươi','Củ quả Đà Lạt'),('DM02_3','Nấm các loại','Nấm tươi các loại'),('DM02_4','Trái cây tươi','Trái cây nội địa và nhập khẩu'),('DM03','Dầu ăn, nước chấm, gia vị','Các loại gia vị thiết yếu cho căn bếp gia đình'),('DM03_1','Dầu ăn các loại','Dầu thực vật chính hãng'),('DM03_2','Nước chấm & Nước mắm','Nước mắm truyền thống và gia vị'),('DM03_3','Gia vị nêm nếm','Hạt nêm, bột ngọt, muối'),('DM04','Sữa các loại','Sữa tươi tiệt trùng, sữa chua, sữa hạt dinh dưỡng'),('DM04_1','Sữa tươi tiệt trùng','Sữa tươi các thương hiệu lớn'),('DM04_2','Sữa chua các loại','Sữa chua ăn và uống'),('DM04_3','Sữa hạt & Dinh dưỡng','Các loại sữa dinh dưỡng'),('DM05','Mì, miến, cháo, phở','Thực phẩm ăn liền tiện lợi, đa dạng hương vị'),('DM05_1','Mì ăn liền','Các loại mì gói, mì tôm'),('DM05_2','Miến, phở, hủ tiếu khô','Đồ khô ăn liền'),('DM05_3','Cháo ăn liền','Cháo dinh dưỡng ăn liền');
/*!40000 ALTER TABLE `danhmucsanpham` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `donhang`
--

DROP TABLE IF EXISTS `donhang`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `donhang` (
  `id` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_khachhang` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_nhanvien` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `do_admin_tao` tinyint(1) NOT NULL DEFAULT '0',
  `id_lichlamviec` int DEFAULT NULL,
  `loai_don` enum('tai_quay','online') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'online',
  `trangthai_donhang` enum('choxacnhan','daxacnhan','danggiao','dagiao','dahuy') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'choxacnhan',
  `ten_nguoinhan` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `sdt_nguoinhan` varchar(15) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `diachi` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `tongtien` decimal(12,2) NOT NULL,
  `tiengiam` decimal(12,2) NOT NULL DEFAULT '0.00',
  `thucthu` decimal(12,2) NOT NULL DEFAULT '0.00',
  `diem_da_cong` int unsigned DEFAULT NULL,
  `phuongthuc_thanhtoan` enum('tienmat','chuyenkhoan','the') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'tienmat',
  `trangthai_thanhtoan` enum('chuathanhtoan','dathanhtoan','dahuy') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'chuathanhtoan',
  `lydo_huy` text COLLATE utf8mb4_unicode_ci,
  `hoan_tien_ngan_hang` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `hoan_tien_so_tai_khoan` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `hoan_tien_chu_tai_khoan` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `hoan_tien_trang_thai` enum('cho_xu_ly','da_hoan') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `thoigian_xacnhan` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `id_khachhang` (`id_khachhang`),
  KEY `id_nhanvien` (`id_nhanvien`),
  KEY `id_lichlamviec` (`id_lichlamviec`),
  CONSTRAINT `donhang_ibfk_1` FOREIGN KEY (`id_khachhang`) REFERENCES `khachhang` (`id`) ON DELETE CASCADE,
  CONSTRAINT `donhang_ibfk_2` FOREIGN KEY (`id_nhanvien`) REFERENCES `nhanvien` (`id`) ON DELETE SET NULL,
  CONSTRAINT `donhang_ibfk_3` FOREIGN KEY (`id_lichlamviec`) REFERENCES `lichlamviec` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `donhang`
--

LOCK TABLES `donhang` WRITE;
/*!40000 ALTER TABLE `donhang` DISABLE KEYS */;
INSERT INTO `donhang` VALUES ('DH01','KH01','NV02',0,2,'online','dagiao','Phạm Minh Tuấn','0988111222','Số 15 Ngõ 68 Cầu Giấy, Hà Nội',230000.00,10000.00,220000.00,NULL,'chuyenkhoan','dathanhtoan',NULL,'2026-10-19 07:30:00','2026-10-19 07:35:00'),('DH02','KH02','NV02',0,3,'tai_quay','dagiao','Hoàng Thu Trang','0977333444','Tòa S2.01 Vinhomes Smart City, Hà Nội',169000.00,0.00,169000.00,NULL,'tienmat','dathanhtoan',NULL,'2026-10-20 15:15:00','2026-10-20 15:20:00'),('DH03','KH01','NV02',0,NULL,'online','daxacnhan','Phạm Minh Tuấn','0988111222','Số 15 Ngõ 68 Cầu Giấy, Hà Nội',148000.00,0.00,148000.00,NULL,'tienmat','dathanhtoan',NULL,'2026-10-20 16:00:00','2026-11-08 14:36:20'),('DH04','KH03',NULL,0,NULL,'online','dahuy','Đỗ Đức Anh','0912555666','Số 102 Giải Phóng, Hai Bà Trưng, Hà Nội',85000.00,0.00,85000.00,NULL,'tienmat','dahuy',NULL,'2026-10-20 16:20:00',NULL),('DH1058','KH658','NV02',0,NULL,'tai_quay','dagiao','Ngô Lan Hương','0337984017','Tại siêu thị',38000.00,0.00,38000.00,NULL,'tienmat','dathanhtoan',NULL,'2026-11-18 03:18:32','2026-11-18 03:18:32'),('DH1114','KH04','NV02',0,NULL,'tai_quay','dagiao','Khách vãng lai','0933999888','Tại siêu thị',92000.00,0.00,92000.00,NULL,'tienmat','dathanhtoan',NULL,'2026-11-09 00:42:17','2026-11-09 00:42:17'),('DH1315','KH917','NV02',0,NULL,'online','daxacnhan','Ngô Lan Hương','0977900933','HN',92000.00,0.00,92000.00,NULL,'tienmat','dathanhtoan',NULL,'2026-11-08 13:55:39','2026-11-08 14:35:17'),('DH1451','KH917','NV02',0,NULL,'online','daxacnhan','Ngô Lan Hương','0977900933','HN',115000.00,0.00,115000.00,NULL,'tienmat','dathanhtoan',NULL,'2026-11-08 14:36:42','2026-11-08 14:36:48'),('DH1546','KH04','NV02',0,NULL,'tai_quay','dagiao','Khách vãng lai','0933999888','Tại siêu thị',8000.00,0.00,8000.00,NULL,'tienmat','dathanhtoan',NULL,'2026-11-11 13:14:26','2026-11-11 13:14:26'),('DH1748','KH917','NV02',0,NULL,'online','dagiao','Ngô Lan Hương','0337984017','HN',115000.00,0.00,115000.00,NULL,'chuyenkhoan','dathanhtoan',NULL,'2026-11-11 00:57:24','2026-11-11 03:16:34'),('DH1892','KH658','NV02',0,NULL,'online','daxacnhan','Ngô Lan Hương','0337984017','HN',92000.00,0.00,92000.00,NULL,'chuyenkhoan','dathanhtoan',NULL,'2026-11-10 13:35:45','2026-11-10 13:36:07'),('DH2244','KH917','NV02',1,NULL,'tai_quay','dagiao','Ngô Lan Hương','0977900933','Tại siêu thị',170000.00,8500.00,161500.00,NULL,'chuyenkhoan','dathanhtoan',NULL,'2026-11-22 12:51:14','2026-11-22 12:51:14'),('DH3207','KH917','NV02',0,NULL,'online','dagiao','Ngô Lan Hương','0337984017','HN',125000.00,0.00,125000.00,NULL,'chuyenkhoan','dathanhtoan',NULL,'2026-11-11 00:35:03','2026-11-11 03:16:39'),('DH3802','KH477','NV02',0,NULL,'tai_quay','dagiao','Phạm Tuấn Dương','0336363636','Tại siêu thị',92000.00,0.00,92000.00,NULL,'tienmat','dathanhtoan',NULL,'2026-11-10 01:28:26','2026-11-10 01:28:26'),('DH4000','KH04','NV02',0,NULL,'tai_quay','dagiao','Khách vãng lai','0933999888','Tại siêu thị',8000.00,0.00,8000.00,NULL,'chuyenkhoan','dathanhtoan',NULL,'2026-11-18 00:33:12','2026-11-18 00:33:12'),('DH4326','KH917','NV02',0,NULL,'online','daxacnhan','Ngô Lan Hương','0977900933','HN',92000.00,0.00,92000.00,NULL,'tienmat','dathanhtoan',NULL,'2026-11-08 14:48:02','2026-11-08 14:48:37'),('DH4505','KH917',NULL,0,NULL,'online','dahuy','Ngô Lan Hương','0977900933','HN',92000.00,0.00,92000.00,NULL,'chuyenkhoan','chuathanhtoan',NULL,'2026-11-10 13:28:32',NULL),('DH4647','KH658','NV02',0,NULL,'online','dagiao','Ngô Lan Hương','0337984017','HN',36000.00,0.00,36000.00,NULL,'tienmat','dathanhtoan',NULL,'2026-11-11 00:52:08','2026-11-11 00:52:39'),('DH5044','KH04','NV02',1,NULL,'tai_quay','dagiao','Khách vãng lai','0933999888','Tại siêu thị',92000.00,0.00,92000.00,NULL,'tienmat','dathanhtoan',NULL,'2026-11-21 13:13:50','2026-11-21 13:13:50'),('DH5248','KH04','NV01',0,NULL,'tai_quay','dagiao','Khách vãng lai','0933999888','Tại siêu thị',92000.00,0.00,92000.00,NULL,'tienmat','dathanhtoan',NULL,'2026-11-08 14:43:34','2026-11-08 14:43:34'),('DH5265','KH917',NULL,0,NULL,'online','dahuy','Ngô Lan Hương','0337984017','HN',35000.00,0.00,35000.00,NULL,'chuyenkhoan','dahuy','Khách hàng chủ động hủy đơn hàng.','2026-11-18 02:01:34',NULL),('DH6001','KH04','NV02',0,NULL,'tai_quay','dagiao','Khách vãng lai','0933999888','Tại siêu thị',92000.00,0.00,92000.00,NULL,'tienmat','dathanhtoan',NULL,'2026-11-15 05:28:40','2026-11-15 05:28:40'),('DH6395','KH917','NV02',0,NULL,'online','dagiao','Ngô Lan Hương','0337984017','HN',34000.00,0.00,34000.00,NULL,'chuyenkhoan','dathanhtoan',NULL,'2026-11-17 13:30:20','2026-11-17 13:31:27'),('DH6455','KH917','NV02',0,NULL,'online','dagiao','Ngô Lan Hương','0337984017','hn',50000.00,0.00,50000.00,NULL,'tienmat','dathanhtoan',NULL,'2026-11-18 00:27:01','2026-11-18 00:27:25'),('DH6485','KH917',NULL,0,NULL,'online','dahuy','Ngô Lan Hương','0312456987','HN',92000.00,0.00,92000.00,NULL,'chuyenkhoan','dahuy',NULL,'2026-11-11 03:24:28',NULL),('DH6513','KH917','NV02',0,NULL,'online','dagiao','Ngô Lan Hương','0337984017','HN',36000.00,0.00,36000.00,NULL,'chuyenkhoan','dathanhtoan',NULL,'2026-11-18 00:59:22','2026-11-18 01:00:07'),('DH6581','KH917','NV02',0,NULL,'online','daxacnhan','Ngô Lan Hương','0977900933','HN',105000.00,0.00,105000.00,NULL,'tienmat','dathanhtoan',NULL,'2026-11-09 01:55:02','2026-11-09 01:55:45'),('DH6642','KH917',NULL,0,NULL,'online','dahuy','Ngô Lan Hương','0337984017','HN',25000.00,0.00,25000.00,NULL,'chuyenkhoan','dahuy','Đồ bị hư','2026-11-11 03:46:51',NULL),('DH6663','KH04','NV02',0,NULL,'tai_quay','dagiao','Khách vãng lai','0933999888','Tại siêu thị',92000.00,0.00,92000.00,NULL,'tienmat','dathanhtoan',NULL,'2026-11-11 13:14:12','2026-11-11 13:14:12'),('DH6739','KH04','NV01',0,NULL,'tai_quay','dagiao','Khách vãng lai','0933999888','Tại siêu thị',92000.00,0.00,92000.00,NULL,'tienmat','dathanhtoan',NULL,'2026-11-09 03:17:26','2026-11-09 03:17:26'),('DH6779','KH917','NV02',0,NULL,'online','dagiao','Ngô Lan Hương','0337984017','HN',8000.00,0.00,8000.00,NULL,'chuyenkhoan','dathanhtoan',NULL,'2026-11-18 03:56:16','2026-11-18 03:56:47'),('DH6832','KH917',NULL,0,NULL,'online','dahuy','Ngô Lan Hương','0977900933','HN',92000.00,0.00,92000.00,NULL,'tienmat','chuathanhtoan',NULL,'2026-11-08 13:38:40',NULL),('DH6946','KH04','NV01',0,NULL,'tai_quay','dagiao','Khách vãng lai','0933999888','Tại siêu thị',92000.00,0.00,92000.00,NULL,'tienmat','dathanhtoan',NULL,'2026-11-09 03:22:33','2026-11-09 03:22:33'),('DH6985','KH04','NV02',1,NULL,'tai_quay','dagiao','Khách vãng lai','0933999888','Tại siêu thị',25000.00,0.00,25000.00,NULL,'the','dathanhtoan',NULL,'2026-11-22 12:51:49','2026-11-22 12:51:49'),('DH702EDE','KH917','NV02',0,NULL,'online','dagiao','Ngô Lan Hương','0337984017','HN',16000.00,320.00,15680.00,1,'tienmat','dathanhtoan',NULL,'2026-11-22 13:01:37','2026-11-22 13:02:11'),('DH8002','KH658','NV02',0,NULL,'tai_quay','dagiao','NLH','0337984017','Tại siêu thị',92000.00,0.00,92000.00,NULL,'chuyenkhoan','dathanhtoan',NULL,'2026-11-10 13:55:48','2026-11-10 13:55:48'),('DH8564','KH917','NV02',0,NULL,'online','daxacnhan','Ngô Lan Hương','0977900933','HN',177000.00,0.00,177000.00,NULL,'tienmat','dathanhtoan',NULL,'2026-11-09 03:17:03','2026-11-09 03:46:29'),('DH8615','KH658','NV02',0,NULL,'online','dagiao','Ngô Lan Hương','0337984017','HN',145000.00,0.00,145000.00,NULL,'chuyenkhoan','dathanhtoan',NULL,'2026-11-11 00:25:06','2026-11-11 00:30:00'),('DH8684','KH04','NV02',1,NULL,'tai_quay','dagiao','Khách vãng lai','0933999888','Tại siêu thị',170000.00,0.00,170000.00,NULL,'chuyenkhoan','dathanhtoan',NULL,'2026-11-21 14:36:38','2026-11-21 14:36:38'),('DH8710','KH04','NV01',0,NULL,'tai_quay','dagiao','Khách vãng lai','0933999888','Tại siêu thị',184000.00,0.00,184000.00,NULL,'tienmat','dathanhtoan',NULL,'2026-11-09 03:23:06','2026-11-09 03:23:06'),('DH9083','KH917','NV02',0,NULL,'online','dagiao','Ngô Lan Hương','0337984017','HN',36000.00,0.00,36000.00,NULL,'chuyenkhoan','dathanhtoan',NULL,'2026-11-11 03:53:18','2026-11-11 03:54:12'),('DH9481','KH917','NV02',0,NULL,'online','daxacnhan','Ngô Lan Hương','0977900933','HN',92000.00,0.00,92000.00,NULL,'tienmat','dathanhtoan',NULL,'2026-11-09 03:51:06','2026-11-09 04:12:13'),('DH9673','KH917','NV02',0,NULL,'online','dagiao','Ngô Lan Hương','0337984017','HN',85000.00,0.00,85000.00,NULL,'chuyenkhoan','dathanhtoan',NULL,'2026-11-15 05:37:00','2026-11-15 05:37:49'),('DHA25818','KH917','NV02',0,NULL,'online','dahuy','Ngô Lan Hương','0337984017','HN',45000.00,900.00,44100.00,NULL,'tienmat','dahuy','Khách kh nhận đơn','2026-11-22 13:04:29','2026-11-22 13:04:53');
/*!40000 ALTER TABLE `donhang` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `items_donhang`
--

DROP TABLE IF EXISTS `items_donhang`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `items_donhang` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_donhang` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_sp` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `soluong` int NOT NULL,
  `gia` decimal(12,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `id_donhang` (`id_donhang`),
  KEY `id_sp` (`id_sp`),
  CONSTRAINT `items_donhang_ibfk_1` FOREIGN KEY (`id_donhang`) REFERENCES `donhang` (`id`) ON DELETE CASCADE,
  CONSTRAINT `items_donhang_ibfk_2` FOREIGN KEY (`id_sp`) REFERENCES `sanpham` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=59 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `items_donhang`
--

LOCK TABLES `items_donhang` WRITE;
/*!40000 ALTER TABLE `items_donhang` DISABLE KEYS */;
INSERT INTO `items_donhang` VALUES (11,'DH6832','SP201',1,92000.00),(12,'DH1315','SP201',1,92000.00),(14,'DH1451','SP212',1,115000.00),(19,'DH5248','SP201',1,92000.00),(20,'DH4326','SP201',1,92000.00),(21,'DH1114','SP201',1,92000.00),(22,'DH6581','SP203',1,105000.00),(23,'DH8564','SP202',1,85000.00),(24,'DH8564','SP201',1,92000.00),(25,'DH6739','SP201',1,92000.00),(26,'DH6946','SP201',1,92000.00),(27,'DH8710','SP201',2,92000.00),(28,'DH9481','SP201',1,92000.00),(29,'DH3802','SP201',1,92000.00),(30,'DH4505','SP201',1,92000.00),(31,'DH1892','SP201',1,92000.00),(32,'DH8002','SP201',1,92000.00),(33,'DH8615','SP210',1,145000.00),(34,'DH3207','SP204',1,125000.00),(36,'DH4647','SP214',1,36000.00),(37,'DH1748','SP212',1,115000.00),(38,'DH6485','SP201',1,92000.00),(39,'DH6642','SP220',1,25000.00),(40,'DH9083','SP214',1,36000.00),(41,'DH6663','SP201',1,92000.00),(42,'DH1546','SP216',1,8000.00),(43,'DH6001','SP201',1,92000.00),(44,'DH9673','SP202',1,85000.00),(45,'DH6395','SP213',1,34000.00),(46,'DH6455','SP215',1,25000.00),(47,'DH6455','SP220',1,25000.00),(48,'DH4000','SP254',1,8000.00),(49,'DH6513','SP235',1,36000.00),(50,'DH5265','SP238',1,35000.00),(51,'DH1058','SP234',1,38000.00),(52,'DH6779','SP216',1,8000.00),(53,'DH5044','SP201',1,92000.00),(54,'DH8684','SP202',2,85000.00),(55,'DH2244','SP202',2,85000.00),(56,'DH6985','SP220',1,25000.00),(57,'DH702EDE','SP223',1,16000.00),(58,'DHA25818','SP245',1,45000.00);
/*!40000 ALTER TABLE `items_donhang` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `khachhang`
--

DROP TABLE IF EXISTS `khachhang`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `khachhang` (
  `id` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_taikhoan` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `hoten` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `sodienthoai` varchar(15) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `diachi` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `ngaysinh` date DEFAULT NULL,
  `gioitinh` enum('nam','nu','khac') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'khac',
  `diemtichluy` int NOT NULL DEFAULT '0',
  `hangthanhvien` enum('Dong','Bac','Vang','KimCuong') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Dong',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `sodienthoai` (`sodienthoai`),
  UNIQUE KEY `id_taikhoan` (`id_taikhoan`),
  CONSTRAINT `khachhang_ibfk_1` FOREIGN KEY (`id_taikhoan`) REFERENCES `nguoidung` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `khachhang`
--

LOCK TABLES `khachhang` WRITE;
/*!40000 ALTER TABLE `khachhang` DISABLE KEYS */;
INSERT INTO `khachhang` VALUES ('KH01','TK04','Phạm Minh Tuấn','0988111222','Số 15 Ngõ 68 Cầu Giấy, Hà Nội','1998-05-12','nam',250,'Bac','2026-10-23 16:09:24'),('KH02','TK05','Hoàng Thu Trang','0977333444','Tòa S2.01 Vinhomes Smart City, Hà Nội','2001-11-20','nu',500,'Bac','2026-10-23 16:09:24'),('KH03','TK06','Đỗ Đức Anh','0912555666','Số 102 Giải Phóng, Hai Bà Trưng, Hà Nội','1995-03-08','nam',100,'Dong','2026-10-23 16:09:24'),('KH04',NULL,'Nguyễn Khách Vãng Lai','0933999888','Mua trực tiếp tại siêu thị',NULL,'khac',10,'Dong','2026-10-23 16:09:24'),('KH477',NULL,'Phạm Tuấn Dương','0336363636','Mua trực tiếp tại siêu thị',NULL,'khac',0,'Dong','2026-11-10 01:28:26'),('KH658',NULL,'Ngô Lan Hương','0337984017','HN',NULL,'khac',0,'Dong','2026-11-10 13:35:45'),('KH917','TK07','Ngô Lan Hương','0977900933','HN',NULL,'khac',1,'Dong','2026-11-08 13:38:40');
/*!40000 ALTER TABLE `khachhang` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `kho_hang`
--

DROP TABLE IF EXISTS `kho_hang`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `kho_hang` (
  `id` int NOT NULL AUTO_INCREMENT,
  `ma_lo` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_sp` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_phieunhap` int DEFAULT NULL,
  `gianhap` decimal(12,2) NOT NULL,
  `hsd` date NOT NULL,
  `sl_kho` int NOT NULL DEFAULT '0',
  `sl_quay` int NOT NULL DEFAULT '0',
  `trangthai` enum('con_hang','can_date','het_hang','da_huy') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'con_hang',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `ma_lo` (`ma_lo`),
  KEY `id_sp` (`id_sp`),
  KEY `id_phieunhap` (`id_phieunhap`),
  CONSTRAINT `kho_hang_ibfk_1` FOREIGN KEY (`id_sp`) REFERENCES `sanpham` (`id`) ON DELETE CASCADE,
  CONSTRAINT `kho_hang_ibfk_2` FOREIGN KEY (`id_phieunhap`) REFERENCES `phieunhap` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=69 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `kho_hang`
--

LOCK TABLES `kho_hang` WRITE;
/*!40000 ALTER TABLE `kho_hang` DISABLE KEYS */;
INSERT INTO `kho_hang` VALUES (10,'LO-5','SP201',1,64400.00,'2027-06-30',26,12,'con_hang','2026-11-04 04:14:00'),(11,'LO-6','SP202',1,59500.00,'2027-06-30',28,16,'con_hang','2026-11-04 04:14:00'),(12,'LO-7','SP203',1,73500.00,'2027-06-30',29,20,'con_hang','2026-11-04 04:14:00'),(13,'LO-8','SP204',1,87500.00,'2027-06-30',29,20,'con_hang','2026-11-04 04:14:00'),(14,'LO-9','SP205',1,101500.00,'2027-06-30',30,20,'con_hang','2026-11-04 04:14:00'),(15,'LO-10','SP206',1,66500.00,'2027-06-30',30,20,'con_hang','2026-11-04 04:14:00'),(16,'LO-11','SP207',1,40600.00,'2027-06-30',30,20,'con_hang','2026-11-04 04:14:00'),(17,'LO-12','SP208',1,31500.00,'2027-06-30',30,20,'con_hang','2026-11-04 04:14:00'),(18,'LO-13','SP209',1,43400.00,'2027-06-30',30,20,'con_hang','2026-11-04 04:14:00'),(19,'LO-14','SP210',1,101500.00,'2027-06-30',29,20,'con_hang','2026-11-04 04:14:00'),(20,'LO-15','SP211',1,68600.00,'2027-06-30',30,20,'con_hang','2026-11-04 04:14:00'),(21,'LO-16','SP212',1,80500.00,'2027-06-30',29,20,'con_hang','2026-11-04 04:14:00'),(22,'LO-17','SP213',1,23800.00,'2027-06-30',29,20,'con_hang','2026-11-04 04:14:00'),(23,'LO-18','SP214',1,25200.00,'2027-06-30',28,20,'con_hang','2026-11-04 04:14:00'),(24,'LO-19','SP215',1,17500.00,'2027-06-30',29,20,'con_hang','2026-11-04 04:14:00'),(25,'LO-20','SP216',2,5600.00,'2027-06-30',29,19,'con_hang','2026-11-04 04:14:00'),(26,'LO-21','SP217',2,10500.00,'2027-06-30',30,20,'con_hang','2026-11-04 04:14:00'),(27,'LO-22','SP218',2,15400.00,'2027-06-30',30,20,'con_hang','2026-11-04 04:14:00'),(28,'LO-23','SP219',2,15400.00,'2027-06-30',30,20,'con_hang','2026-11-04 04:14:00'),(29,'LO-24','SP220',2,17500.00,'2027-06-30',29,19,'con_hang','2026-11-04 04:14:00'),(30,'LO-25','SP221',2,12600.00,'2027-06-30',30,20,'con_hang','2026-11-04 04:14:00'),(31,'LO-26','SP222',2,13300.00,'2027-06-30',30,20,'con_hang','2026-11-04 04:14:00'),(32,'LO-27','SP223',2,11200.00,'2027-06-30',29,20,'con_hang','2026-11-04 04:14:00'),(33,'LO-28','SP224',2,14700.00,'2027-06-30',30,20,'con_hang','2026-11-04 04:14:00'),(34,'LO-29','SP225',2,45500.00,'2027-06-30',30,20,'con_hang','2026-11-04 04:14:00'),(35,'LO-30','SP226',2,19600.00,'2027-06-30',30,20,'con_hang','2026-11-04 04:14:00'),(36,'LO-31','SP227',2,24500.00,'2027-06-30',30,20,'con_hang','2026-11-04 04:14:00'),(37,'LO-32','SP228',3,36400.00,'2027-06-30',30,20,'con_hang','2026-11-04 04:14:00'),(38,'LO-33','SP229',3,40600.00,'2027-06-30',30,20,'con_hang','2026-11-04 04:14:00'),(39,'LO-34','SP230',3,50400.00,'2027-06-30',30,20,'con_hang','2026-11-04 04:14:00'),(40,'LO-35','SP231',3,33600.00,'2027-06-30',30,20,'con_hang','2026-11-04 04:14:00'),(41,'LO-36','SP232',3,87500.00,'2027-06-30',30,20,'con_hang','2026-11-04 04:14:00'),(42,'LO-37','SP233',3,22400.00,'2027-06-30',30,20,'con_hang','2026-11-04 04:14:00'),(43,'LO-38','SP234',3,26600.00,'2027-06-30',30,19,'con_hang','2026-11-04 04:14:00'),(44,'LO-39','SP235',3,25200.00,'2027-06-30',29,20,'con_hang','2026-11-04 04:14:00'),(45,'LO-40','SP236',3,4200.00,'2027-06-30',30,20,'con_hang','2026-11-04 04:14:00'),(46,'LO-41','SP237',4,25200.00,'2027-06-30',30,20,'con_hang','2026-11-04 04:14:00'),(47,'LO-42','SP238',4,24500.00,'2027-06-30',30,20,'con_hang','2026-11-04 04:14:00'),(48,'LO-43','SP239',4,26600.00,'2027-06-30',30,20,'con_hang','2026-11-04 04:14:00'),(49,'LO-44','SP240',4,20300.00,'2027-06-30',30,20,'con_hang','2026-11-04 04:14:00'),(50,'LO-45','SP241',4,18900.00,'2027-06-30',30,20,'con_hang','2026-11-04 04:14:00'),(51,'LO-46','SP242',4,22400.00,'2027-06-30',30,20,'con_hang','2026-11-04 04:14:00'),(52,'LO-47','SP243',4,17500.00,'2027-06-30',30,20,'con_hang','2026-11-04 04:14:00'),(53,'LO-48','SP244',4,23800.00,'2027-06-30',30,20,'con_hang','2026-11-04 04:14:00'),(54,'LO-49','SP245',4,31500.00,'2027-06-30',30,20,'con_hang','2026-11-04 04:14:00'),(55,'LO-50','SP246',3,82600.00,'2027-06-30',30,20,'con_hang','2026-11-04 04:14:00'),(56,'LO-51','SP247',3,161000.00,'2027-06-30',30,20,'con_hang','2026-11-04 04:14:00'),(57,'LO-52','SP248',3,66500.00,'2027-06-30',30,20,'con_hang','2026-11-04 04:14:00'),(58,'LO-53','SP249',3,94500.00,'2027-06-30',30,20,'con_hang','2026-11-04 04:14:00'),(59,'LO-54','SP250',3,8400.00,'2027-06-30',30,20,'con_hang','2026-11-04 04:14:00'),(60,'LO-55','SP251',3,31500.00,'2027-06-30',30,20,'con_hang','2026-11-04 04:14:00'),(61,'LO-56','SP252',3,16800.00,'2027-06-30',30,20,'con_hang','2026-11-04 04:14:00'),(62,'LO-57','SP253',3,12600.00,'2027-06-30',30,20,'con_hang','2026-11-04 04:14:00'),(63,'LO-58','SP254',3,5600.00,'2027-06-30',30,19,'con_hang','2026-11-04 04:14:00'),(64,'LO20261110456','SP201',6,64400.00,'2026-11-18',0,15,'con_hang','2026-11-10 03:43:14'),(65,'LO20261110824','SP201',7,25000.00,'2026-11-25',6,12,'con_hang','2026-11-10 03:46:49'),(66,'LO20261110993','SP201',7,25000.00,'2026-11-26',19,9,'con_hang','2026-11-10 03:46:49'),(67,'LO20261110735','SP201',8,25000.00,'2026-11-15',0,-1,'con_hang','2026-11-10 04:04:37'),(68,'LO20261115378','SP201',12,65000.00,'2026-11-30',9,1,'con_hang','2026-11-15 05:17:31');
/*!40000 ALTER TABLE `kho_hang` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `khuyen_mai`
--

DROP TABLE IF EXISTS `khuyen_mai`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `khuyen_mai` (
  `id` int NOT NULL AUTO_INCREMENT,
  `tenchuongtrinh` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `hangthanhvien` enum('TatCa','Dong','Bac','Vang','KimCuong') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'TatCa',
  `phan_tram_giam` decimal(5,2) NOT NULL,
  `dontoithieu` decimal(12,2) NOT NULL DEFAULT '0.00',
  `batdau` datetime NOT NULL,
  `ketthuc` datetime NOT NULL,
  `trangthai` enum('hoatdong','tamdung') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'hoatdong',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `khuyen_mai`
--

LOCK TABLES `khuyen_mai` WRITE;
/*!40000 ALTER TABLE `khuyen_mai` DISABLE KEYS */;
INSERT INTO `khuyen_mai` VALUES (1,'Mùa xuân phải có hoa đào','TatCa',10.00,100000.00,'2026-11-21 21:13:00','2026-12-03 21:13:00','hoatdong','2026-11-21 14:14:13');
/*!40000 ALTER TABLE `khuyen_mai` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `lichlamviec`
--

DROP TABLE IF EXISTS `lichlamviec`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `lichlamviec` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_nhanvien` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_ca` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `ngaylam` date NOT NULL,
  `trangthai_diemdanh` enum('chuadiemdanh','dunggio','dimuon','vangmat') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'chuadiemdanh',
  `thoigian_diemdanh` timestamp NULL DEFAULT NULL,
  `ghichu` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `id_nhanvien` (`id_nhanvien`),
  KEY `id_ca` (`id_ca`),
  CONSTRAINT `lichlamviec_ibfk_1` FOREIGN KEY (`id_nhanvien`) REFERENCES `nhanvien` (`id`) ON DELETE CASCADE,
  CONSTRAINT `lichlamviec_ibfk_2` FOREIGN KEY (`id_ca`) REFERENCES `calamviec` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `lichlamviec`
--

LOCK TABLES `lichlamviec` WRITE;
/*!40000 ALTER TABLE `lichlamviec` DISABLE KEYS */;
INSERT INTO `lichlamviec` VALUES (1,'NV01','CA01','2026-10-19','chuadiemdanh',NULL,NULL),(2,'NV02','CA01','2026-10-19','dimuon','2026-11-09 02:59:00','Đi chơi vs eD'),(3,'NV02','CA02','2026-10-20','dimuon','2026-11-09 02:58:43','Ngủ quên'),(4,'NV01','CA03','2026-10-20','chuadiemdanh',NULL,NULL),(5,'NV02','CA02','2026-11-09','dimuon','2026-11-10 01:11:59','Ngu quen'),(6,'NV02','CA02','2026-11-11','dimuon','2026-11-11 13:11:43','Ngu quen'),(7,'NV02','CA01','2026-11-09','dimuon','2026-11-09 03:58:07','Ngu quen'),(8,'NV01','CA01','2026-11-10','dimuon','2026-11-10 03:29:01','Ngu quen'),(10,'NV03','CA02','2026-11-15','dunggio','2026-11-15 06:41:50','Điểm danh đúng giờ'),(11,'NV03','CA01','2026-11-16','dimuon','2026-11-18 03:45:55','Tắc đường'),(12,'NV02','CA01','2026-11-16','dimuon','2026-11-18 03:29:13','Ngu quen');
/*!40000 ALTER TABLE `lichlamviec` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `nguoidung`
--

DROP TABLE IF EXISTS `nguoidung`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `nguoidung` (
  `id` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `matkhau` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('admin','staff','storekeeper','customer') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'customer',
  `trangthai` enum('hoatdong','bikhoa') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'hoatdong',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `nguoidung`
--

LOCK TABLES `nguoidung` WRITE;
/*!40000 ALTER TABLE `nguoidung` DISABLE KEYS */;
INSERT INTO `nguoidung` VALUES ('TK01','admin@sieuthi.vn','$2y$10$HsiTrZkzu2TOlIAikc4EIesHSR4B3Mbv9niLvdPCDQDvbQxeWFZeu','admin','hoatdong','2026-10-18 14:31:13'),('TK02','thukho@sieuthi.vn','$2y$10$DXhEsgtYVarg.nzWZ1p4BuwQILv8gzkgcOXzhjRCntaSwP5eWmHyO','storekeeper','hoatdong','2026-10-18 14:31:13'),('TK03','banhang@sieuthi.vn','$2y$10$R4zwYvI6hJn7p9iuQm0iEenZJhrTMPbXt/Pf2MoaTIyvd0NNtln6i','staff','hoatdong','2026-10-18 14:31:13'),('TK04','tuanpham@gmail.com','123456','customer','hoatdong','2026-10-18 14:31:13'),('TK05','thutrang@gmail.com','123456','customer','hoatdong','2026-10-18 14:31:13'),('TK06','ducanh@gmail.com','123456','customer','hoatdong','2026-10-18 14:31:13'),('TK07','nlh@gmail.com','$2y$10$MRrcDZ.2eROOoDrHq6EWoOqmPkhnrfeYWZa3CppjjSeqm6Z9MR8RW','customer','hoatdong','2026-11-08 13:36:33'),('TK08','quocchinh0305@gmail.com','$2y$10$.lhGr3.gE16M5XAOq6whneRFhOwBaT.YadAG8NV8JC9se0q1wmGAW','storekeeper','bikhoa','2026-11-15 05:08:14');
/*!40000 ALTER TABLE `nguoidung` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `nhacungcap`
--

DROP TABLE IF EXISTS `nhacungcap`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `nhacungcap` (
  `id` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `tennhacungcap` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `sodienthoai` varchar(15) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `diachi` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `nhacungcap`
--

LOCK TABLES `nhacungcap` WRITE;
/*!40000 ALTER TABLE `nhacungcap` DISABLE KEYS */;
INSERT INTO `nhacungcap` VALUES ('NCC01','Công ty Cổ phần Chăn nuôi C.P. Việt Nam','02835123456','KCN Biên Hòa 2, TP. Biên Hòa, Đồng Nai'),('NCC02','Nông trại Rau sạch Đà Lạt GAP','02633888999','Phường 8, TP. Đà Lạt, Lâm Đồng'),('NCC03','Công ty Cổ phần Hàng tiêu dùng Masan','02862555666','Tòa nhà Central Plaza, Quận 1, TP. HCM'),('NCC04','Công ty Cổ phần Sữa Việt Nam (Vinamilk)','02854155555','Số 10 Tân Trào, Quận 7, TP. HCM');
/*!40000 ALTER TABLE `nhacungcap` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `nhanvien`
--

DROP TABLE IF EXISTS `nhanvien`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `nhanvien` (
  `id` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_taikhoan` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `hoten` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `sodienthoai` varchar(15) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `cccd` varchar(12) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `diachi` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `ngaysinh` date DEFAULT NULL,
  `gioitinh` enum('nam','nu','khac') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'nam',
  `chucvu` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `luong_coban` decimal(12,2) NOT NULL DEFAULT '0.00',
  `ngayvaolam` date NOT NULL,
  `trangthai` enum('danglam','tamnghi','danghiviec') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'danglam',
  PRIMARY KEY (`id`),
  UNIQUE KEY `id_taikhoan` (`id_taikhoan`),
  UNIQUE KEY `cccd` (`cccd`),
  CONSTRAINT `nhanvien_ibfk_1` FOREIGN KEY (`id_taikhoan`) REFERENCES `nguoidung` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `nhanvien`
--

LOCK TABLES `nhanvien` WRITE;
/*!40000 ALTER TABLE `nhanvien` DISABLE KEYS */;
INSERT INTO `nhanvien` VALUES ('NV01','TK02','Trần Văn Kho','0901000002','001099012345','Quận Đống Đa, Hà Nội','1992-04-15','nam','Nhân viên thủ kho',9500000.00,'2024-03-01','danglam'),('NV02','TK03','Lê Thị Thu Ngân','0901000003','001198054321','Quận Thanh Xuân, Hà Nội','1999-09-22','nu','Nhân viên thu ngân & duyệt đơn',8500000.00,'2025-01-10','danglam'),('NV03','TK08','Vương Quốc Chính','033798401','001206002734','Hà Nội','2006-05-03','nam','Nhân viên thủ kho',10000000.00,'2026-11-15','danghiviec');
/*!40000 ALTER TABLE `nhanvien` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `nhatky_thao_tac`
--

DROP TABLE IF EXISTS `nhatky_thao_tac`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `nhatky_thao_tac` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_nguoidung` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `hanh_dong` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `doi_tuong` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `ma_doi_tuong` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `noi_dung` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_nhatky_nguoidung` (`id_nguoidung`),
  KEY `idx_nhatky_doi_tuong` (`doi_tuong`,`ma_doi_tuong`),
  CONSTRAINT `fk_nhatky_nguoidung` FOREIGN KEY (`id_nguoidung`) REFERENCES `nguoidung` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `nhatky_thao_tac`
--

LOCK TABLES `nhatky_thao_tac` WRITE;
/*!40000 ALTER TABLE `nhatky_thao_tac` DISABLE KEYS */;
INSERT INTO `nhatky_thao_tac` VALUES (1,'TK01','duyet_don','donhang','DH702EDE','Nhân viên duyệt đơn và trừ tồn kho.','2026-11-22 13:02:11'),(2,'TK01','duyet_don','donhang','DHA25818','Nhân viên duyệt đơn và trừ tồn kho.','2026-11-22 13:04:53'),(3,'TK01','huy_don','donhang','DHA25818','Khách kh nhận đơn','2026-11-22 13:05:07');
/*!40000 ALTER TABLE `nhatky_thao_tac` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `phieu_giam_gia`
--

DROP TABLE IF EXISTS `phieu_giam_gia`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `phieu_giam_gia` (
  `id` int NOT NULL AUTO_INCREMENT,
  `ma` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `hangthanhvien` enum('TatCa','Dong','Bac','Vang','KimCuong') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'TatCa',
  `phan_tram_giam` decimal(5,2) NOT NULL,
  `dontoithieu` decimal(12,2) NOT NULL DEFAULT '0.00',
  `batdau` datetime NOT NULL,
  `ketthuc` datetime NOT NULL,
  `soluong` int NOT NULL DEFAULT '1',
  `soluongdadung` int NOT NULL DEFAULT '0',
  `trangthai` enum('hoatdong','tamdung') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'hoatdong',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_phieu_giam_gia_ma` (`ma`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `phieu_giam_gia`
--

LOCK TABLES `phieu_giam_gia` WRITE;
/*!40000 ALTER TABLE `phieu_giam_gia` DISABLE KEYS */;
INSERT INTO `phieu_giam_gia` VALUES (1,'SANSALECUCSOC','TatCa',5.00,50000.00,'2026-11-21 21:14:00','2026-12-11 21:14:00',1,1,'hoatdong','2026-11-21 14:14:55');
/*!40000 ALTER TABLE `phieu_giam_gia` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `phieu_giam_gia_sudung`
--

DROP TABLE IF EXISTS `phieu_giam_gia_sudung`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `phieu_giam_gia_sudung` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_phieu` int NOT NULL,
  `id_khachhang` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_donhang` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `sotiengiam` decimal(12,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_donhang_phieu` (`id_donhang`,`id_phieu`),
  KEY `fk_phieu_sudung_phieu` (`id_phieu`),
  KEY `fk_phieu_sudung_khachhang` (`id_khachhang`),
  CONSTRAINT `fk_phieu_sudung_donhang` FOREIGN KEY (`id_donhang`) REFERENCES `donhang` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_phieu_sudung_khachhang` FOREIGN KEY (`id_khachhang`) REFERENCES `khachhang` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_phieu_sudung_phieu` FOREIGN KEY (`id_phieu`) REFERENCES `phieu_giam_gia` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `phieu_giam_gia_sudung`
--

LOCK TABLES `phieu_giam_gia_sudung` WRITE;
/*!40000 ALTER TABLE `phieu_giam_gia_sudung` DISABLE KEYS */;
INSERT INTO `phieu_giam_gia_sudung` VALUES (1,1,'KH917','DH2244',8500.00,'2026-11-22 12:51:14');
/*!40000 ALTER TABLE `phieu_giam_gia_sudung` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `phieunhap`
--

DROP TABLE IF EXISTS `phieunhap`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `phieunhap` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_nhacungcap` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_nhanvien` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `ngaynhap` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `tongtien` decimal(12,2) NOT NULL DEFAULT '0.00',
  `ghichu` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `id_nhacungcap` (`id_nhacungcap`),
  KEY `id_nhanvien` (`id_nhanvien`),
  CONSTRAINT `phieunhap_ibfk_1` FOREIGN KEY (`id_nhacungcap`) REFERENCES `nhacungcap` (`id`) ON DELETE CASCADE,
  CONSTRAINT `phieunhap_ibfk_2` FOREIGN KEY (`id_nhanvien`) REFERENCES `nhanvien` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `phieunhap`
--

LOCK TABLES `phieunhap` WRITE;
/*!40000 ALTER TABLE `phieunhap` DISABLE KEYS */;
INSERT INTO `phieunhap` VALUES (1,'NCC01','NV01','2026-11-04 02:00:00',26565000.00,'Nhập hàng từ C.P Việt Nam (Thịt, cá, trứng)'),(2,'NCC02','NV01','2026-11-04 02:15:00',6174000.00,'Nhập hàng từ Rau sạch Đà Lạt GAP'),(3,'NCC03','NV01','2026-11-04 02:30:00',24192000.00,'Nhập hàng từ Hàng tiêu dùng Masan'),(4,'NCC04','NV01','2026-11-04 02:45:00',6321000.00,'Nhập hàng từ Sữa Việt Nam Vinamilk'),(6,'NCC01','NV01','2026-11-10 03:43:14',1288000.00,'Nhập hàng thủ kho thực hiện'),(7,'NCC01','NV01','2026-11-10 03:46:49',1250000.00,'Nhập kho nhiều sản phẩm'),(8,'NCC01','NV01','2026-11-10 04:04:37',25000.00,'Nhập kho nhiều sản phẩm'),(12,'NCC01','NV03','2026-11-15 05:17:31',650000.00,'Nhập kho nhiều sản phẩm');
/*!40000 ALTER TABLE `phieunhap` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `phieuxuat`
--

DROP TABLE IF EXISTS `phieuxuat`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `phieuxuat` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_nhanvien` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_nhacungcap` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ngayxuat` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `loai_xuat` enum('len_quay_ke','xuat_huy_hsd','tra_nha_cung_cap') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'len_quay_ke',
  `ghichu` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `id_nhanvien` (`id_nhanvien`),
  KEY `id_nhacungcap` (`id_nhacungcap`),
  CONSTRAINT `phieuxuat_ibfk_1` FOREIGN KEY (`id_nhanvien`) REFERENCES `nhanvien` (`id`) ON DELETE CASCADE,
  CONSTRAINT `phieuxuat_ibfk_2` FOREIGN KEY (`id_nhacungcap`) REFERENCES `nhacungcap` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `phieuxuat`
--

LOCK TABLES `phieuxuat` WRITE;
/*!40000 ALTER TABLE `phieuxuat` DISABLE KEYS */;
INSERT INTO `phieuxuat` VALUES (1,'NV01',NULL,'2026-10-21 01:30:00','len_quay_ke','Xuất bổ sung quầy rau tươi ca sáng'),(2,'NV01',NULL,'2026-10-22 10:00:00','xuat_huy_hsd','Tiêu hủy sữa chua hỏng bao bì'),(3,'NV01',NULL,'2026-11-10 03:48:51','len_quay_ke','Xuất lên kệ'),(5,'NV01',NULL,'2026-11-10 14:08:39','len_quay_ke',''),(6,'NV01',NULL,'2026-11-10 14:10:44','len_quay_ke',''),(7,'NV01',NULL,'2026-11-10 14:10:59','len_quay_ke',''),(8,'NV03',NULL,'2026-11-15 05:46:58','len_quay_ke','Xuất lên kệ'),(9,'NV01',NULL,'2026-11-17 14:02:59','len_quay_ke','Xuất lên kệ');
/*!40000 ALTER TABLE `phieuxuat` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sanpham`
--

DROP TABLE IF EXISTS `sanpham`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sanpham` (
  `id` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_danhmuc` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_nhacungcap` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `mavach` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `tensp` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `giasp` decimal(12,2) NOT NULL,
  `donvi` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'Hộp',
  `image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `mota` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `trangthai` enum('dangban','ngungban') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'dangban',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `mavach` (`mavach`),
  KEY `id_danhmuc` (`id_danhmuc`),
  KEY `id_nhacungcap` (`id_nhacungcap`),
  CONSTRAINT `sanpham_ibfk_1` FOREIGN KEY (`id_danhmuc`) REFERENCES `danhmucsanpham` (`id`) ON DELETE CASCADE,
  CONSTRAINT `sanpham_ibfk_2` FOREIGN KEY (`id_nhacungcap`) REFERENCES `nhacungcap` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sanpham`
--

LOCK TABLES `sanpham` WRITE;
/*!40000 ALTER TABLE `sanpham` DISABLE KEYS */;
INSERT INTO `sanpham` VALUES ('SP201','DM01_1','NCC01','8930011001','Thịt nạc dăm heo C.P khay 500g',92000.00,'Khay','nac-dam.jpg','Thịt heo tươi sạch, mềm ngon.','dangban','2026-11-04 04:00:41'),('SP202','DM01_1','NCC01','8930011002','Ba chỉ heo C.P khay 500g',85000.00,'Khay','ba-chi.jpg','Ba rọi heo tỷ lệ nạc mỡ cân đối.','dangban','2026-11-04 04:00:41'),('SP203','DM01_1','NCC01','8930011003','Sườn xào non heo khay 500g',105000.00,'Khay','suon-non.jpg','Sườn non tươi ngon, thích hợp nấu canh hoặc rán.','dangban','2026-11-04 04:00:41'),('SP204','DM01_2','NCC01','8930012001','Bắp bò Úc cắt lát khay 300g',125000.00,'Khay','bap-bo.jpg','Bắp bò Úc nhập khẩu chất lượng cao.','dangban','2026-11-04 04:00:41'),('SP205','DM01_2','NCC01','8930012002','Thịt bò phi lê Úc khay 300g',145000.00,'Khay','bo-phi-le.jpg','Thịt phi lê mềm, thích hợp làm bò lúc lắc.','dangban','2026-11-04 04:00:41'),('SP206','DM01_2','NCC01','8930012003','Gân bò rút xương khay 300g',95000.00,'Khay','gan-bo.jpg','Gân bò dai giòn sần sật.','dangban','2026-11-04 04:00:41'),('SP207','DM01_3','NCC01','8930013001','Đùi gà ta tươi làm sạch 500g',58000.00,'Khay','dui-ga.jpg','Đùi gà ta săn chắc, thơm ngon.','dangban','2026-11-04 04:00:41'),('SP208','DM01_3','NCC01','8930013002','Ức gà phi lê C.P khay 500g',45000.00,'Khay','uc-ga.jpg','Ức gà ít béo, thích hợp ăn kiêng, tập gym.','dangban','2026-11-04 04:00:41'),('SP209','DM01_3','NCC01','8930013003','Cánh gà tươi C.P khay 500g',62000.00,'Khay','canh-ga.jpg','Cánh gà tươi ngon, hợp làm món chiên nước mắm.','dangban','2026-11-04 04:00:41'),('SP210','DM01_4','NCC01','8930014001','Cá hồi phi lê tươi ngon 300g',145000.00,'Khay','ca-hoi.jpg','Cá hồi giàu Omega-3 tốt cho sức khỏe.','dangban','2026-11-04 04:00:41'),('SP211','DM01_4','NCC01','8930014002','Tôm thẻ chân trắng tươi khay 300g',98000.00,'Khay','tom-the.jpg','Tôm thẻ tươi sống, thịt ngọt chắc.','dangban','2026-11-04 04:00:41'),('SP212','DM01_4','NCC01','8930014003','Mực ống tươi cấp đông khay 300g',115000.00,'Khay','muc-ong.jpg','Mực ống tươi ngon, giòn ngọt.','dangban','2026-11-04 04:00:41'),('SP213','DM01_5','NCC01','8930015001','Trứng gà ta Ba Huân hộp 10 quả',34000.00,'Hộp','trung-ga.jpg','Trứng gà sạch chọn lọc.','dangban','2026-11-04 04:00:41'),('SP214','DM01_5','NCC01','8930015002','Trứng vịt sạch hộp 10 quả',36000.00,'Hộp','trung-vit.jpg','Trứng vịt to đều, lòng đỏ đậm.','dangban','2026-11-04 04:00:41'),('SP215','DM01_5','NCC01','8930015003','Trứng cút sạch khay 30 quả',25000.00,'Khay','trung-cut.jpg','Trứng cút tươi sạch, bổ dưỡng.','dangban','2026-11-04 04:00:41'),('SP216','DM02_1','NCC02','8930021001','Rau muống sạch VietGAP túi 300g',8000.00,'Túi','rau-muong.jpg','Rau muống xanh tươi an toàn.','dangban','2026-11-04 04:00:41'),('SP217','DM02_1','NCC02','8930021002','Rau cải ngọt VietGAP túi 500g',15000.00,'Túi','cai-ngot.jpg','Cải ngọt tươi ngon nấu canh.','dangban','2026-11-04 04:00:41'),('SP218','DM02_1','NCC02','8930021003','Rau xà lách thủy canh khay 300g',22000.00,'Khay','xa-lach.jpg','Xà lách sạch ăn kèm đồ nướng, salad.','dangban','2026-11-04 04:00:41'),('SP219','DM02_2','NCC02','8930022001','Khoai tây Đà Lạt túi 500g',22000.00,'Túi','khoai-tay.jpg','Khoai tây củ tròn đều, nhiều bột.','dangban','2026-11-04 04:00:41'),('SP220','DM02_2','NCC02','8930022002','Cà chua Đà Lạt kg',25000.00,'Kg','ca-chua.jpg','Cà chua chín đỏ tự nhiên, mọng nước.','dangban','2026-11-04 04:00:41'),('SP221','DM02_2','NCC02','8930022003','Cà rốt Đà Lạt túi 500g',18000.00,'Túi','ca-rot.jpg','Cà rốt tươi giòn, giàu vitamin A.','dangban','2026-11-04 04:00:41'),('SP222','DM02_3','NCC02','8930023001','Nấm đùi gà tươi khay 200g',19000.00,'Khay','nam-dui.jpg','Nấm tươi ngon, giàu dinh dưỡng.','dangban','2026-11-04 04:00:41'),('SP223','DM02_3','NCC02','8930023002','Nấm kim châm Hàn Quốc gói 150g',16000.00,'Gói','nam-kim-cham.jpg','Nấm kim châm giòn ngọt thả lẩu.','dangban','2026-11-04 04:00:41'),('SP224','DM02_3','NCC02','8930023003','Nấm đùi gà baby khay 200g',21000.00,'Khay','nam-baby.jpg','Nấm non mềm ngọt tự nhiên.','dangban','2026-11-04 04:00:41'),('SP225','DM02_4','NCC02','8930024001','Táo Gala tươi nhập khẩu kg',65000.00,'Kg','tao-gala.jpg','Táo giòn ngọt mọng nước.','dangban','2026-11-04 04:00:41'),('SP226','DM02_4','NCC02','8930024002','Chuối tiêu dưỡng sinh nải',28000.00,'Nải','chuoi-tieu.jpg','Chuối tiêu chín tự nhiên thơm ngon.','dangban','2026-11-04 04:00:41'),('SP227','DM02_4','NCC02','8930024003','Cam sành tươi loại 1 kg',35000.00,'Kg','cam-sanh.jpg','Cam mọng nước, nhiều vitamin C.','dangban','2026-11-04 04:00:41'),('SP228','DM03_1','NCC03','8930031001','Dầu ăn Neptune Light chai 1L',52000.00,'Chai','dau-neptune.jpg','Dầu ăn thực vật cao cấp tốt cho tim.','dangban','2026-11-04 04:00:41'),('SP229','DM03_1','NCC03','8930031002','Dầu đậu nành Simply chai 1L',58000.00,'Chai','dau-simply.jpg','Dầu đậu nành nguyên chất 100%.','dangban','2026-11-04 04:00:41'),('SP230','DM03_1','NCC03','8930031003','Dầu gạo lứt Tường An chai 1L',72000.00,'Chai','dau-gao.jpg','Dầu gạo cao cấp giàu dưỡng chất.','dangban','2026-11-04 04:00:41'),('SP231','DM03_2','NCC03','8930032001','Nước mắm Nam Ngư chai 900ml',48000.00,'Chai','nam-ngu.jpg','Nước mắm thơm ngon đậm đà.','dangban','2026-11-04 04:00:41'),('SP232','DM03_2','NCC03','8930032002','Nước mắm Hạnh Phúc chai 60 độ đạm',125000.00,'Chai','hanh-phuc.jpg','Nước mắm cốt nguyên chất cao cấp.','dangban','2026-11-04 04:00:41'),('SP233','DM03_2','NCC03','8930032003','Nước tương Maggi chai 700ml',32000.00,'Chai','maggi.jpg','Nước tương lên men tự nhiên thơm ngon.','dangban','2026-11-04 04:00:41'),('SP234','DM03_3','NCC03','8930033001','Hạt nêm Knorr từ thịt gói 400g',38000.00,'Gói','knorr.jpg','Hạt nêm ngọt thịt đậm đà.','dangban','2026-11-04 04:00:41'),('SP235','DM03_3','NCC03','8930033002','Bột ngọt Ajinomoto gói 450g',36000.00,'Gói','ajinomoto.jpg','Bột ngọt tinh khiết chất lượng.','dangban','2026-11-04 04:00:41'),('SP236','DM03_3','NCC03','8930033003','Muối i-ốt Bạc Liêu gói 500g',6000.00,'Gói','muoi-iot.jpg','Muối sạch tinh chế bổ sung i-ốt.','dangban','2026-11-04 04:00:41'),('SP237','DM04_1','NCC04','8930041001','Sữa tươi TH true MILK ít đường 1L',36000.00,'Hộp','sua-th.jpg','Sữa tươi sạch nguyên chất.','dangban','2026-11-04 04:00:41'),('SP238','DM04_1','NCC04','8930041002','Sữa tươi Vinamilk 100% hộp 1L',35000.00,'Hộp','sua-vm.jpg','Sữa tươi dinh dưỡng cho cả nhà.','dangban','2026-11-04 04:00:41'),('SP239','DM04_1','NCC04','8930041003','Sữa tươi Dalat Milk có đường 946ml',38000.00,'Hộp','dalat-milk.jpg','Sữa tươi thanh trùng thuần khiết.','dangban','2026-11-04 04:00:41'),('SP240','DM04_2','NCC04','8930042001','Sữa chua ăn Vinamilk có đường lốc 4',29000.00,'Lốc','sc-vinamilk.jpg','Sữa chua lên men mịn ngon.','dangban','2026-11-04 04:00:41'),('SP241','DM04_2','NCC04','8930042002','Sữa chua dẻo Ba Vì lốc 4 hộp',27000.00,'Lốc','sc-bavi.jpg','Sữa chua dẻo thơm ngon vị truyền thống.','dangban','2026-11-04 04:00:41'),('SP242','DM04_2','NCC04','8930042003','Sữa chua uống Probi dâu lốc 4',32000.00,'Lốc','probi.jpg','Bổ sung lợi khuẩn tốt cho hệ tiêu hóa.','dangban','2026-11-04 04:00:41'),('SP243','DM04_3','NCC04','8930043001','Sữa đậu nành Fami hộp 1L',25000.00,'Hộp','fami.jpg','Sữa đậu nành nguyên chất thơm ngon.','dangban','2026-11-04 04:00:41'),('SP244','DM04_3','NCC04','8930043002','Sữa hạt ngũ cốc Vinasoy hộp 1L',34000.00,'Hộp','vinasoy.jpg','Sữa hạt dinh dưỡng tốt cho sức khỏe.','dangban','2026-11-04 04:00:41'),('SP245','DM04_3','NCC04','8930043003','Sữa óc chó hạnh nhân Hàn Quốc lốc 3',45000.00,'Lốc','oc-cho.jpg','Sữa hạt cao cấp nhập khẩu.','dangban','2026-11-04 04:00:41'),('SP246','DM05_1','NCC03','8930051001','Thùng mì Hảo Hảo tôm chua cay (30 gói)',118000.00,'Thùng','hao-hao.jpg','Mì quốc dân vị tôm chua cay.','dangban','2026-11-04 04:00:41'),('SP247','DM05_1','NCC03','8930051002','Thùng mì Omachi bò hầm (30 gói)',230000.00,'Thùng','omachi.jpg','Mì khoai tây dai ngon đậm đà.','dangban','2026-11-04 04:00:41'),('SP248','DM05_1','NCC03','8930051003','Thùng mì Kokomi đại 30 gói',95000.00,'Thùng','kokomi.jpg','Mì sợi dai ngon, nước dùng đậm vị.','dangban','2026-11-04 04:00:41'),('SP249','DM05_2','NCC03','8930052001','Phở bò ăn liền Vifon thùng 30 gói',135000.00,'Thùng','pho-bo.jpg','Phở bò đậm đà hương vị truyền thống.','dangban','2026-11-04 04:00:41'),('SP250','DM05_2','NCC03','8930052002','Hủ tiếu Nam Vang khô gói 100g',12000.00,'Gói','hu-tieu.jpg','Sợi hủ tiếu dai ngon chuẩn vị.','dangban','2026-11-04 04:00:41'),('SP251','DM05_2','NCC03','8930052003','Miến dong nguyên chất gói 500g',45000.00,'Gói','mien-dong.jpg','Miến dong sạch không phẩm màu.','dangban','2026-11-04 04:00:41'),('SP252','DM05_3','NCC03','8930053001','Cháo thịt bằm Gấu Béo lốc 5 gói',24000.00,'Lốc','chao-gau.jpg','Cháo ăn liền thơm ngon dinh dưỡng.','dangban','2026-11-04 04:00:41'),('SP253','DM05_3','NCC03','8930053002','Cháo yến mạch thịt bằm SG Food gói',18000.00,'Gói','chao-yen.jpg','Cháo yến mạch bổ dưỡng tiện lợi.','dangban','2026-11-04 04:00:41'),('SP254','DM05_3','NCC03','8930053003','Cháo sườn vị Việt San gói 50g',8000.00,'Gói','chao-suon.jpg','Cháo sườn ăn nhanh thơm ngon.','dangban','2026-11-04 04:00:41');
/*!40000 ALTER TABLE `sanpham` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'quanlysieuthi'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-11-22 20:38:55
