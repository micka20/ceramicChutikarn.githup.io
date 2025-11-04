<?php
// --- ส่วนเชื่อมต่อฐานข้อมูล ---
$servername = "localhost"; //เป็น IP ของเครื่องตัวเอง
$username = "root"; // <-- แก้ไขเป็น username ของเครื่องแม่
$password = "12345678";     // <-- แก้ไขเป็น password ของเครื่องแม่
$dbname = "chutikarnceramic";
// สร้างการเชื่อมต่อ
$conn = new mysqli($servername, $username, $password, $dbname);
$conn->set_charset("utf8");

// ตรวจสอบการเชื่อมต่อ
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// --- ตรวจสอบว่าเป็นการร้องขอรูปภาพหรือไม่ ---
if (isset($_GET['action']) && $_GET['action'] == 'get_image') {
    if (isset($_GET['pd_ID']) && isset($_GET['img'])) {
        $product_id = $_GET['pd_ID'];
        $img_num = intval($_GET['img']);
        $image_column = "pd_image" . $img_num;

        $sql_img = "SELECT $image_column FROM product WHERE pd_ID = ?";
        $stmt_img = $conn->prepare($sql_img);
        $stmt_img->bind_param("s", $product_id);
        $stmt_img->execute();
        $result_img = $stmt_img->get_result();

        if ($result_img->num_rows > 0) {
            $row_img = $result_img->fetch_assoc();
            header("Content-type: image/jpeg");
            echo $row_img[$image_column];
        }
        $stmt_img->close();
        $conn->close();
        exit(); // จบการทำงานทันทีหลังจากส่งรูปภาพ
    }
}

// --- หากไม่ใช่การร้องขอรูปภาพ ให้ดึงข้อมูลสินค้าเพื่อแสดงผลหน้าเว็บ ---
$product_id = isset($_GET['pd_ID']) ? $_GET['pd_ID'] : 'PD-0001';
$sql_product = "SELECT * FROM product WHERE pd_ID = ?";
$stmt_product = $conn->prepare($sql_product);
$stmt_product->bind_param("s", $product_id);
$stmt_product->execute();
$result_product = $stmt_product->get_result();
$product = $result_product->fetch_assoc();

if (!$product) {
    die("ไม่พบสินค้าที่คุณต้องการ");
}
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
            <div class="logo">หน้าหลัก</div>
            <div class="nav-right">
                <input type="text" class="search-box" placeholder="ค้นหาสินค้า...">
                <div class="cart-icon">🛒<span class="cart-count" id="cartCount">1</span></div>
                <div class="user-info">👤สมาชิก:สุดหล่อ หล่อแทร่</div>
            </div>
        </div>
    </header>

    <div class="breadcrumb">
      <a href="#">หน้าแรก</a>
      <a> / สินค้า / <?php echo htmlspecialchars($product['pd_name']); ?></a>
    </div>

    <div class="product-container">
        <div class="thumbnail-list">
            <div class="thumbnail active" onclick="changeImage(0)">
                <img src="product.php?action=get_image&pd_ID=<?php echo $product['pd_ID']; ?>&img=1" alt="<?php echo htmlspecialchars($product['pd_name']); ?> 1">
            </div>
            <div class="thumbnail" onclick="changeImage(1)">
                <img src="product.php?action=get_image&pd_ID=<?php echo $product['pd_ID']; ?>&img=2" alt="<?php echo htmlspecialchars($product['pd_name']); ?> 2">
            </div>
            <div class="thumbnail" onclick="changeImage(2)">
                <img src="product.php?action=get_image&pd_ID=<?php echo $product['pd_ID']; ?>&img=3" alt="<?php echo htmlspecialchars($product['pd_name']); ?> 3">
            </div>
        </div>

        <div class="main-image-container">
            <img id="mainImage" class="main-image" src="product.php?action=get_image&pd_ID=<?php echo $product['pd_ID']; ?>&img=1" alt="<?php echo htmlspecialchars($product['pd_name']); ?>">
        </div>
        
        <div class="product-details">
            <h1 class="product-title"><?php echo htmlspecialchars($product['pd_name']); ?></h1>
            <div class="price">฿<?php echo number_format($product['pd_saleprice'], 2); ?></div>
            <div class="availability">สินค้าเหลือทั้งหมด <?php echo htmlspecialchars($product['pd_number']); ?> <?php echo htmlspecialchars($product['pd_unit']); ?></div>
            <h2 class="product-subtitle">รายละเอียดสินค้า</h2> 
            <h3 class="product-subtitle"><?php echo htmlspecialchars($product['pd_details']); ?></h3> 
              
            <div class="quantity-section">
                <div class="quantity-controls">
                    <button class="quantity-btn" onclick="decreaseQty()">−</button>
                    <input type="number" id="quantity" class="quantity-input" value="1" min="1" max="<?php echo $product['pd_number']; ?>">
                    <button class="quantity-btn" onclick="increaseQty()">+</button>
                </div>
            </div>

            <div class="action-buttons">
                <button class="btn btn-add-cart" onclick="addToCart()">กดใส่ตะกร้า</button>
                <button class="btn btn-buy-now" onclick="buyNow()">ซื้อเลย</button>
            </div>
        </div>
    </div>

    <script>
        const maxStock = <?php echo $product['pd_number']; ?>;
        const productPrice = <?php echo $product['pd_saleprice']; ?>;
        const productID = '<?php echo $product['pd_ID']; ?>';

        // สร้าง URL ของรูปภาพแบบไดนามิกให้เรียกไฟล์ตัวเอง
        const images = [
            `product.php?action=get_image&pd_ID=${productID}&img=1`,
            `product.php?action=get_image&pd_ID=${productID}&img=2`,
            `product.php?action=get_image&pd_ID=${productID}&img=3`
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

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ตกแต่ง</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
        }

        .header {
            background-color: white;
            padding: 12px 0;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }

        .nav-container {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 20px;
        }

        .logo {
            font-size: 20px;
            font-weight: bold;
            color: #333;
        }

        .nav-links {
            display: flex;
            gap: 25px;
        }

        .nav-links a {
            text-decoration: none;
            color: #666;
            font-size: 14px;
        }

        .nav-right {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .search-box {
            padding: 6px 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            width: 180px;
            font-size: 14px;
        }

        .icons {
            display: flex;
            gap: 10px;
        }

        .icon {
            padding: 8px;
            cursor: pointer;
            font-size: 16px;
        }

        .cart-badge {
            position: relative;
        }

        .cart-count {
            position: absolute;
            top: -2px;
            right: -2px;
            background-color: #dc3545;
            color: white;
            border-radius: 50%;
            width: 18px;
            height: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 10px;
        }

        .breadcrumb {
            max-width: 1200px;
            margin: 15px auto;
            padding: 0 20px;
            color: #666;
            font-size: 14px;
        }

        .breadcrumb a {
            color: #666;
            text-decoration: none;
        }

        .product-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
            display: grid;
            grid-template-columns: 120px 1fr 320px;
            gap: 25px;
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .thumbnail-list {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .thumbnail {
            width: 100px;
            height: 100px;
            border: 2px solid #e0e0e0;
            border-radius: 6px;
            cursor: pointer;
            overflow: hidden;
            transition: border-color 0.2s;
            background-color: #f8f9fa;
        }

        .thumbnail:hover {
            border-color: #007bff;
        }

        .thumbnail.active {
            border-color: #dc3545;
        }

        .thumbnail img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .main-image-container {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 450px;
            background-color: #f8f9fa;
            border-radius: 8px;
            padding: 20px;
        }

        .main-image {
            max-width: 100%;
            max-height: 450px;
            object-fit: contain;
        }

        .product-details {
            padding: 10px 0;
        }

        .product-title {
            font-size: 24px;
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
        }

        .product-subtitle {
            font-size: 16px;
            color: #666;
            margin-bottom: 20px;
        }

        .price {
            font-size: 28px;
            font-weight: bold;
            color: #dc3545;
            margin-bottom: 15px;
        }

        .availability {
            color: #28a745;
            font-size: 14px;
            margin-bottom: 25px;
        }

        .quantity-section {
            margin-bottom: 20px;
        }

        .quantity-controls {
            display: flex;
            align-items: center;
            border: 1px solid #ddd;
            border-radius: 4px;
            width: fit-content;
        }

        .quantity-btn {
            width: 35px;
            height: 35px;
            border: none;
            background-color: #f8f9fa;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
        }

        .quantity-btn:hover {
            background-color: #e9ecef;
        }

        .quantity-input {
            width: 50px;
            height: 35px;
            text-align: center;
            border: none;
            border-left: 1px solid #ddd;
            border-right: 1px solid #ddd;
            font-size: 14px;
        }

        .action-buttons {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .btn {
            padding: 12px 20px;
            border: none;
            border-radius: 4px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s;
            text-align: center;
        }

        .btn-add-cart {
            background-color: #dc3545;
            color: white;
        }

        .btn-add-cart:hover {
            background-color: #c82333;
        }

        .btn-buy-now {
            background-color: #007bff;
            color: white;
        }

        .btn-buy-now:hover {
            background-color: #0056b3;
        }

        .btn-contact {
            background-color: #28a745;
            color: white;
            margin-top: 15px;
        }

        .btn-contact:hover {
            background-color: #218838;
        }

        @media (max-width: 768px) {
            .product-container {
                grid-template-columns: 1fr;
                gap: 20px;
                margin: 10px;
                padding: 15px;
            }
            
            .thumbnail-list {
                flex-direction: row;
                overflow-x: auto;
            }
            
            .nav-container {
                flex-wrap: wrap;
                gap: 10px;
            }
            
            .nav-links {
                order: 3;
                width: 100%;
                justify-content: center;
            }
        }

        a:hover {
          color: #a44a3f;
        }

    </style>
</head>
<body>
    <header class="header">
        <div class="nav-container">
            <div class="logo">หน้าหลัก</div>
            <div class="nav-right">
                <input type="text" class="search-box" placeholder="ค้นหาสินค้า...">
                <div class="cart-icon">
                    🛒
                    <span class="cart-count" id="cartCount">1</span>
                </div>
                <div class="user-info">👤สมาชิก:สุดหล่อ หล่อแทร่</div>
            </div>
            
        </div>
    </header>

    <div class="breadcrumb">
      <a href="home.php">หน้าแรก</a>
      <a>
          / เครื่องใช้ในครัวเรือน / ถ้วยชงมัทฉะ A1
      </a>
    </div>

    <div class="product-container">
        <div class="thumbnail-list">
            <div class="thumbnail active" onclick="changeImage(0)">
                <img src="LINE_ALBUM_ceramic_250817_1.jpg" alt="เครื่องใช้ในครัวเรือน 1">
            </div>
            <div class="thumbnail" onclick="changeImage(1)">
                <img src="LINE_ALBUM_ceramic_250817_3.jpg" alt="เครื่องใช้ในครัวเรือน 2">
            </div>
            <div class="thumbnail" onclick="changeImage(2)">
                <img src="LINE_ALBUM_ceramic_250817_4.jpg" alt="เครื่องใช้ในครัวเรือน 3">
            </div>
        </div>

        <div class="main-image-container">
            <img id="mainImage" class="main-image" 
                 src="LINE_ALBUM_ceramic_250817_2.jpg" 
                 alt="ประเภทตกแต่ง">
        </div>

        <div class="product-details">
            <h1 class="product-title">ถ้วยชงมัทฉะ ( ขนาดเล็ก)</h1>
             <div class="price">$192.00</div>
             <div class="availability">สินค้าเหลือทั้งหมด 15 ชิ้น</div>
            <h2 class="product-subtitle">รายละเอียดสินค้า </h2> 
              <h3 class="product-subtitle">ถ้วยชงชาหรือกาแฟทำจากเซรามิคคุณภาพดี เหมาะสำหรับการใช้งานในบ้านหรือสำนักงาน ดีไซน์เรียบง่าย สีสันธรรมชาติ ให้ความรู้สึกอบอุ่นและผ่อนคลาย </h3>   
               
              <div class="quantity-section">
                <div class="quantity-controls">
                    <button class="quantity-btn" onclick="decreaseQty()">−</button>
                    <input type="number" id="quantity" class="quantity-input" value="1" min="1" max="15">
                    <button class="quantity-btn" onclick="increaseQty()">+</button>
                </div>
            </div>

            <div class="action-buttons">
                <button class="btn btn-add-cart" onclick="window.location.href='222.html'">กดใส่ตะกร้า</button>
                <button class="btn btn-buy-now"onclick="window.location.href='333.html'">ซื้อเลย</button>
                
            </div>
        </div>
    </div>

            

    <script>
        let cartItemCount = 4;
        const maxStock = 15;
        
        const images = [
            "LINE_ALBUM_ceramic_250817_1.jpg",
            "LINE_ALBUM_ceramic_250817_3.jpg",
            "LINE_ALBUM_ceramic_250817_4.jpg"
        ];

        function changeImage(index) {
            const mainImage = document.getElementById('mainImage');
            const thumbnails = document.querySelectorAll('.thumbnail');
            
            // Update active thumbnail
            thumbnails.forEach(thumb => thumb.classList.remove('active'));
            thumbnails[index].classList.add('active');
            
            // Change main image
            mainImage.src = images[index];
        }

        function increaseQty() {
            const qtyInput = document.getElementById('quantity');
            const currentQty = parseInt(qtyInput.value);
            if (currentQty < maxStock) {
                qtyInput.value = currentQty + 1;
            }
        }

        function decreaseQty() {
            const qtyInput = document.getElementById('quantity');
            const currentQty = parseInt(qtyInput.value);
            if (currentQty > 1) {
                qtyInput.value = currentQty - 1;
            }
        }

        function addToCart() {
            const quantity = parseInt(document.getElementById('quantity').value);
            cartItemCount += quantity;
            document.getElementById('cartCount').textContent = cartItemCount;
            
            // Simple notification
            alert(`เพิ่ม ${quantity} ชิ้น ลงในตะกร้าเรียบร้อยแล้ว!`);
        }

        function buyNow() {
            const quantity = parseInt(document.getElementById('quantity').value);
            const total = (192 * quantity).toFixed(2);
            alert(`ดำเนินการสั่งซื้อ ${quantity} ชิ้น\nยอดรวม: $${total}`);
        }


        function showCart() {
            alert(`🛒 ตะกร้าสินค้า\nจำนวนสินค้า: ${cartItemCount} รายการ\n\nคลิกเพื่อดูรายละเอียดเพิ่มเติม`);
        }

        // Handle quantity input validation
        document.getElementById('quantity').addEventListener('input', function() {
            let value = parseInt(this.value);
            if (isNaN(value) || value < 1) this.value = 1;
            if (value > maxStock) this.value = maxStock;
        });
    </script>
</body>
</html>