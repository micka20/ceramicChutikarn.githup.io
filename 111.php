<?php
// --- ส่วนเชื่อมต่อฐานข้อมูล ---
$servername = "10.106.208.46"; // หรือ "localhost" หากไฟล์นี้อยู่บนเซิร์ฟเวอร์เดียวกับฐานข้อมูล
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

// --- ดึงข้อมูลสินค้าเพื่อแสดงผลหน้าเว็บ ---
// ใช้ pd_ID จาก URL ถ้าไม่มีให้ใช้ PD-0001 เป็นค่าเริ่มต้น
$product_id = isset($_GET['pd_ID']) ? $_GET['pd_ID'] : 'PD-0001'; 
$sql_product = "SELECT * FROM product WHERE pd_ID = ?";
$stmt_product = $conn->prepare($sql_product);
$stmt_product->bind_param("s", $product_id);
$stmt_product->execute();
$result_product = $stmt_product->get_result();
$product = $result_product->fetch_assoc();

// ถ้าไม่พบสินค้า ให้หยุดการทำงาน
if (!$product) {
    die("ไม่พบสินค้าที่คุณต้องการ (ID: " . htmlspecialchars($product_id) . ")");
}

// *** ส่วนที่แก้ไข: กำหนดตัวแปรสำหรับที่อยู่โฟลเดอร์รูปภาพ ***
$image_folder = 'uploads/';

?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($product['pd_name']); ?></title>
    <style>
        /* CSS ทั้งหมดของคุณจะอยู่ที่นี่ (เหมือนเดิม) */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f8f9fa; }
        .header { background-color: white; padding: 12px 0; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
        .nav-container { max-width: 1200px; margin: 0 auto; display: flex; justify-content: space-between; align-items: center; padding: 0 20px; }
        .logo { font-size: 20px; font-weight: bold; color: #333; }
        .nav-right { display: flex; align-items: center; gap: 15px; }
        .search-box { padding: 6px 12px; border: 1px solid #ddd; border-radius: 4px; width: 180px; font-size: 14px; }
        .cart-count { background-color: #dc3545; color: white; border-radius: 50%; width: 18px; height: 18px; display: inline-flex; align-items: center; justify-content: center; font-size: 10px; position: relative; top: -8px; right: 8px;}
        .breadcrumb { max-width: 1200px; margin: 15px auto; padding: 0 20px; color: #666; font-size: 14px; }
        .breadcrumb a { color: #666; text-decoration: none; }
        .product-container { max-width: 1200px; margin: 0 auto; padding: 20px; display: grid; grid-template-columns: 120px 1fr 320px; gap: 25px; background-color: white; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
        .thumbnail-list { display: flex; flex-direction: column; gap: 10px; }
        .thumbnail { width: 100px; height: 100px; border: 2px solid #e0e0e0; border-radius: 6px; cursor: pointer; overflow: hidden; transition: border-color 0.2s; background-color: #f8f9fa; }
        .thumbnail.active { border-color: #dc3545; }
        .thumbnail img { width: 100%; height: 100%; object-fit: cover; }
        .main-image-container { display: flex; align-items: center; justify-content: center; min-height: 450px; background-color: #f8f9fa; border-radius: 8px; padding: 20px; }
        .main-image { max-width: 100%; max-height: 450px; object-fit: contain; }
        .product-details { padding: 10px 0; }
        .product-title { font-size: 24px; font-weight: 600; color: #333; margin-bottom: 8px; }
        .product-subtitle { font-size: 16px; color: #666; margin-bottom: 20px; }
        .price { font-size: 28px; font-weight: bold; color: #dc3545; margin-bottom: 15px; }
        .availability { color: #28a745; font-size: 14px; margin-bottom: 25px; }
        .quantity-controls { display: flex; align-items: center; border: 1px solid #ddd; border-radius: 4px; width: fit-content; }
        .quantity-btn { width: 35px; height: 35px; border: none; background-color: #f8f9fa; cursor: pointer; display: flex; align-items: center; justify-content: center; font-size: 16px; }
        .quantity-input { width: 50px; height: 35px; text-align: center; border: none; border-left: 1px solid #ddd; border-right: 1px solid #ddd; font-size: 14px; }
        .action-buttons { display: flex; flex-direction: column; gap: 10px; }
        .btn { padding: 12px 20px; border: none; border-radius: 4px; font-size: 14px; font-weight: 500; cursor: pointer; text-align: center; }
        .btn-add-cart { background-color: #dc3545; color: white; }
        .btn-buy-now { background-color: #007bff; color: white; }
        a:hover { color: #a44a3f; }
        @media (max-width: 768px) { .product-container { grid-template-columns: 1fr; } .thumbnail-list { flex-direction: row; } }
    </style>
</head>
<body>
    <header class="header">
        <div class="nav-container">
            <a href="http://10.106.85.244/projectChutikarn/home.php" class="logo">หน้าหลัก</a>
            <div class="nav-right">
                <input type="text" class="search-box" placeholder="ค้นหาสินค้า...">
                <div class="cart-icon">🛒<span class="cart-count" id="cartCount">0</span></div>
                <div class="user-info">👤 สมาชิก</div>
            </div>
        </div>
    </header>

    <div class="breadcrumb">
        <a href="#">หน้าแรก</a> / <a href="#">สินค้า</a> / <?php echo htmlspecialchars($product['pd_name']); ?>
    </div>

    <div class="product-container">
        <div class="thumbnail-list">
            <div class="thumbnail active" onclick="changeImage(0)">
                <img src="<?php echo $image_folder . htmlspecialchars($product['pd_image1']); ?>" alt="<?php echo htmlspecialchars($product['pd_name']); ?> 1">
            </div>
            <div class="thumbnail" onclick="changeImage(1)">
                <img src="<?php echo $image_folder . htmlspecialchars($product['pd_image2']); ?>" alt="<?php echo htmlspecialchars($product['pd_name']); ?> 2">
            </div>
            <div class="thumbnail" onclick="changeImage(2)">
                <img src="<?php echo $image_folder . htmlspecialchars($product['pd_image3']); ?>" alt="<?php echo htmlspecialchars($product['pd_name']); ?> 3">
            </div>
        </div>

        <div class="main-image-container">
            <img id="mainImage" class="main-image" src="<?php echo $image_folder . htmlspecialchars($product['pd_image1']); ?>" alt="<?php echo htmlspecialchars($product['pd_name']); ?>">
        </div>
 
        <div class="product-details">
            <h1 class="product-title"><?php echo htmlspecialchars($product['pd_name']); ?></h1>
            <div class="price">฿<?php echo number_format($product['pd_saleprice'], 2); ?></div>
            <div class="availability">สินค้าเหลือทั้งหมด: <?php echo htmlspecialchars($product['pd_number']); ?> <?php echo htmlspecialchars($product['pd_unit']); ?></div>
            <h2 class="product-subtitle">รายละเอียดสินค้า</h2> 
            <p class="product-subtitle"><?php echo htmlspecialchars($product['pd_details']); ?></p> 
 
            <div class="quantity-section">
                <div class="quantity-controls">
                    <button class="quantity-btn" onclick="decreaseQty()">−</button>
                    <input type="number" id="quantity" class="quantity-input" value="1" min="1" max="<?php echo $product['pd_number']; ?>">
                    <button class="quantity-btn" onclick="increaseQty()">+</button>
                </div>
            </div>

            <div class="action-buttons">
                <button class="btn btn-add-cart" onclick="window.location.href='http://10.106.85.244/projectChutikarn/222.html'">กดใส่ตะกร้า</button>
                <button class="btn btn-buy-now" onclick="buyNow()">ซื้อเลย</button>
            </div>
        </div>
    </div>

    <script>
        // ดึงข้อมูลจาก PHP มาใช้ใน JavaScript
        const maxStock = <?php echo intval($product['pd_number']); ?>;
        const productPrice = <?php echo floatval($product['pd_saleprice']); ?>;
        const productID = '<?php echo $product['pd_ID']; ?>';
        const imageFolder = '<?php echo $image_folder; ?>';

        // *** ส่วนที่แก้ไข: สร้าง URL ของรูปภาพให้ถูกต้อง ***
        const images = [
            imageFolder + '<?php echo htmlspecialchars($product['pd_image1']); ?>',
            imageFolder + '<?php echo htmlspecialchars($product['pd_image2']); ?>',
            imageFolder + '<?php echo htmlspecialchars($product['pd_image3']); ?>'
        ];

        function changeImage(index) {
            document.getElementById('mainImage').src = images[index];
            document.querySelectorAll('.thumbnail').forEach(thumb => thumb.classList.remove('active'));
            document.querySelectorAll('.thumbnail')[index].classList.add('active');
        }

        function increaseQty() {
            const qtyInput = document.getElementById('quantity');
            let currentQty = parseInt(qtyInput.value);
            if (currentQty < maxStock) qtyInput.value = currentQty + 1;
        }

        function decreaseQty() {
            const qtyInput = document.getElementById('quantity');
            let currentQty = parseInt(qtyInput.value);
            if (currentQty > 1) qtyInput.value = currentQty - 1;
        }

        function addToCart() {
            const quantity = parseInt(document.getElementById('quantity').value);
            alert(`เพิ่ม ${quantity} ชิ้น ลงในตะกร้าเรียบร้อยแล้ว!`);
        }

        function buyNow() {
            const quantity = parseInt(document.getElementById('quantity').value);
            const total = (productPrice * quantity).toFixed(2);
            alert(`ดำเนินการสั่งซื้อ ${quantity} ชิ้น\nยอดรวม: ฿${total}`);
        }
    </script>
</body>
</html>

<?php
// --- ปิดการเชื่อมต่อฐานข้อมูล ---
$stmt_product->close();
$conn->close();
?>