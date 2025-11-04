<?php
// --- 1. ส่วนเชื่อมต่อฐานข้อมูล (เหมือนเดิม) ---
$servername = "10.106.208.46"; // IP ของเครื่องแม่ (Server)
$username   = "root";
$password   = "12345678";
$dbname     = "chutikarnceramic";

// สร้างการเชื่อมต่อ
$conn = new mysqli($servername, $username, $password, $dbname);
$conn->set_charset("utf8");

// ตรวจสอบการเชื่อมต่อ
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// --- 2. ดึงข้อมูลสินค้าทั้งหมดจากฐานข้อมูล ---
// เราจะดึงข้อมูลเฉพาะที่จำเป็นสำหรับหน้านี้ คือ ID, ชื่อ, ราคา, และรูปภาพแรก
$sql = "SELECT pd_ID, pd_name, pd_saleprice, pd_image1 FROM product ORDER BY pd_ID DESC"; // DESC เพื่อให้สินค้าใหม่ล่าสุดขึ้นก่อน
$result = $conn->query($sql);

// ที่อยู่ของโฟลเดอร์ที่เก็บรูปภาพ
$image_folder = 'uploads/'; 
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>หน้าแรก - Chutikarn Ceramic</title>
    <style>
        /* --- 3. CSS สำหรับจัดหน้าให้สวยงาม --- */
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            background-color: #f4f4f4;
            margin: 0;
        }
        .container {
            max-width: 1200px;
            margin: 20px auto;
            padding: 0 15px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        .header h1 {
            color: #333;
        }
        .product-grid {
            display: grid;
            /* กำหนดให้มี 4 คอลัมน์ และปรับลดลงตามขนาดจอ */
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
        }
        .product-card {
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            overflow: hidden;
            text-decoration: none; /* เอาขีดเส้นใต้ลิงก์ออก */
            color: #333;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 15px rgba(0,0,0,0.15);
        }
        .product-image {
            width: 100%;
            height: 220px;
            object-fit: cover; /* ทำให้รูปภาพเต็มกรอบโดยไม่เสียสัดส่วน */
            background-color: #f8f9fa;
        }
        .product-info {
            padding: 15px;
        }
        .product-name {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 8px;
            /* ป้องกันชื่อยาวเกินไป */
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .product-price {
            font-size: 18px;
            font-weight: bold;
            color: #dc3545;
        }
    </style>
</head>
<body>

    <div class="container">
        <div class="header">
            <h1>รายการสินค้าทั้งหมด</h1>
        </div>

        <div class="product-grid">
            <?php
            // --- 4. วนลูปแสดงผลข้อมูลสินค้า ---
            if ($result->num_rows > 0) {
                // วนลูปข้อมูลทีละแถว
                while($row = $result->fetch_assoc()) {
                    // สร้าง URL สำหรับหน้ารายละเอียดสินค้า
                    $detail_page_url = "111.php?pd_ID=" . urlencode($row['pd_ID']);
            ?>
                    <a href="<?php echo $detail_page_url; ?>" class="product-card">
                        <img src="<?php echo $image_folder . htmlspecialchars($row['pd_image1']); ?>" alt="<?php echo htmlspecialchars($row['pd_name']); ?>" class="product-image">
                        <div class="product-info">
                            <div class="product-name"><?php echo htmlspecialchars($row['pd_name']); ?></div>
                            <div class="product-price">฿<?php echo number_format($row['pd_saleprice'], 2); ?></div>
                        </div>
                    </a>
            <?php
                }
            } else {
                echo "<p>ไม่พบสินค้าในระบบ</p>";
            }
            // ปิดการเชื่อมต่อฐานข้อมูล
            $conn->close();
            ?>
        </div>
    </div>

</body>
</html>