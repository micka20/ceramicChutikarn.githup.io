<?php
// กำหนดให้ browser รู้ว่าข้อมูลที่จะส่งกลับไปเป็น JSON
header('Content-Type: application/json; charset=utf-8');

// --- 1. การเชื่อมต่อฐานข้อมูล (เหมือนในไฟล์ create_order.php) ---
$servername = "localhost";
$username = "root";
$password = "12345678";
$dbname = "chutikarnceramic1";

$conn = new mysqli($servername, $username, $password, $dbname);
$conn->set_charset("utf8");

// ตรวจสอบการเชื่อมต่อ
if ($conn->connect_error) {
    // ส่ง JSON กลับไปพร้อมข้อความ error ในกรณีที่เชื่อมต่อไม่ได้
    echo json_encode(['error' => 'Connection failed: ' . $conn->connect_error]);
    exit();
}


// --- 2. รับค่า shop_id ที่ส่งมาจาก JavaScript ---
// ตรวจสอบว่ามี shop_id ส่งมาหรือไม่
if (!isset($_GET['shop_id']) || empty($_GET['shop_id'])) {
    // ถ้าไม่มี ให้ส่ง array ว่างกลับไป
    echo json_encode([]);
    exit();
}
$shop_id = $_GET['shop_id'];


// --- 3. เขียน SQL Query เพื่อดึงข้อมูลสินค้าที่ผูกกับร้านค้านั้นๆ ---
$products = [];

// *** จุดสำคัญ: Query นี้เป็นการ JOIN ระหว่างตาราง product และตาราง shoppd ***
// ตาราง shoppd คือตารางที่ใช้เชื่อมว่าสินค้าชิ้นไหน (pd_ID) อยู่ในร้านค้าใด (shop_ID)
// หากคุณใช้ชื่อตารางหรือคอลัมน์อื่น ให้แก้ไขตรงนี้
$sql = "SELECT p.pd_ID, p.pd_name, p.pd_costprice, p.pd_unit
        FROM product p
        INNER JOIN shoppd sp ON p.pd_ID = sp.pd_ID
        WHERE sp.shop_ID = ?
        ORDER BY p.pd_name ASC";

$stmt = $conn->prepare($sql);
if ($stmt) {
    // Bind ตัวแปร shop_id เข้าไปใน query เพื่อป้องกัน SQL Injection
    $stmt->bind_param("s", $shop_id);
    
    // สั่งให้ query ทำงาน
    $stmt->execute();
    
    // ดึงผลลัพธ์
    $result = $stmt->get_result();
    
    // วนลูปเพื่อนำข้อมูลใส่ใน array $products
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
    
    $stmt->close();
}

$conn->close();


// --- 4. ส่งข้อมูลกลับไปในรูปแบบ JSON ---
// JavaScript ที่ไฟล์ create_order.php จะรอรับข้อมูลนี้
echo json_encode($products);
?>