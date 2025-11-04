<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>สร้างใบสั่งซื้อ - ระบบจัดการคลังสินค้า</title>
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        /* CSS เหมือนเดิมทั้งหมด */
        body { font-family: 'Sarabun', sans-serif; margin: 0; background-color: #f0f2f5; }
        .container { max-width: 1100px; margin: 2rem auto; padding: 2rem; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; }
        .header h1 { font-size: 2.2rem; color: #333; margin: 0; }
        .header .actions button {
            border: none; padding: 0.75rem 1.5rem; border-radius: 8px; font-size: 1rem;
            font-weight: 600; cursor: pointer; transition: background-color 0.3s ease; margin-left: 1rem;
        }
        .btn-secondary { background-color: #6c757d; color: white; }
        .btn-primary { background-color: #007bff; color: white; }
        .form-card { background-color: #ffffff; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); padding: 2.5rem; }
        .form-section { margin-bottom: 2rem; border-bottom: 1px solid #e9ecef; padding-bottom: 2rem; }
        .form-section:last-child { border-bottom: none; }
        .form-section h2 { font-size: 1.5rem; color: #A44A3F; margin: 0 0 1.5rem 0; }
        .grid-container { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1.5rem; }
        .form-group label { display: block; margin-bottom: 0.5rem; font-weight: 600; color: #555; }
        .form-control, select.form-control {
            width: 100%; padding: 0.75rem; font-size: 1rem; border: 1px solid #ced4da;
            border-radius: 8px; box-sizing: border-box; background-color: #fff;
        }
        select.form-control {
            -webkit-appearance: none; appearance: none;
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%23343a40' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M2 5l6 6 6-6'/%3e%3c/svg%3e");
            background-repeat: no-repeat; background-position: right 0.75rem center; background-size: 16px 12px;
        }
        .items-table { width: 100%; border-collapse: collapse; margin-top: 1.5rem; }
        .items-table th, .items-table td { padding: 0.75rem; text-align: left; vertical-align: middle; }
        .items-table thead { background-color: #f8f9fa; }
        .items-table td { border-bottom: 1px solid #e9ecef; }
        .item-row .form-control { font-size: 0.95rem; padding: 0.5rem; }
        .item-row .total-col { font-weight: 600; }
        .delete-row-btn { background: none; border: none; color: #dc3545; cursor: pointer; font-size: 1.2rem; }
        .add-item-btn {
            background-color: #e7f3ff; color: #007bff; border: 1px dashed #007bff; border-radius: 8px;
            padding: 0.75rem; font-weight: 600; width: 100%; margin-top: 1rem; cursor: pointer;
        }
        .totals-section { display: flex; justify-content: flex-end; margin-top: 2rem; }
        .totals-table { width: 100%; max-width: 350px; font-size: 1.1rem; }
        .totals-table td { padding: 0.5rem 0; }
        .totals-table tr td:first-child { color: #6c757d; }
        .totals-table tr td:last-child { text-align: right; font-weight: 600; }
        .totals-table tr.grand-total td {
            font-size: 1.5rem; font-weight: 700; color: #A44A3F;
            padding-top: 1rem; border-top: 2px solid #343a40;
        }
        .stock-info { font-size: 0.85rem; color: #6c757d; margin-top: 4px; }
    </style>
</head>
<body>

    <div class="container">
        <div class="header">
            <h1><i class="fas fa-plus-circle" style="color: #007bff;"></i> สร้างใบสั่งซื้อ</h1>
            <div class="actions">
                <button class="btn-secondary" onclick="window.history.back();">ยกเลิก</button>
                <button id="createPoBtn" class="btn-primary">สร้างใบสั่งซื้อ</button>
            </div>
        </div>

        <div class="form-card">
            <div class="form-section">
                <h2>ข้อมูลทั่วไป</h2>
                <div class="grid-container">
                    <div class="form-group">
                        <label for="supplier">ซัพพลายเออร์</label>
                        <select id="supplier" class="form-control">
                            <option value="">-- เลือกซัพพลายเออร์ --</option>
                            <option value="1">โรงงานเซรามิก ลำปาง</option>
                            <option value="2">ดีไซน์ดินเผา โคราช</option>
                            <option value="3">เครื่องปั้นดินเผาด่านเกวียน</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="poDate">วันที่สั่งซื้อ</label>
                        <input type="date" id="poDate" class="form-control">
                    </div>
                     <div class="form-group">
                        <label for="shippingAddress">ที่อยู่จัดส่ง</label>
                        <input type="text" id="shippingAddress" class="form-control" value="คลังหลัก: 99 ถ.มิตรภาพ ต.ในเมือง" readonly>
                    </div>
                </div>
            </div>

            <div class="form-section">
                <h2>รายการสินค้า</h2>
                <table class="items-table">
                    <thead>
                        <tr>
                            <th style="width: 45%;">สินค้า</th>
                            <th style="width: 15%;">จำนวน</th>
                            <th style="width: 15%;">ราคา/หน่วย (฿)</th>
                            <th style="width: 20%;">ยอดรวม</th>
                            <th style="width: 5%;"></th>
                        </tr>
                    </thead>
                    <tbody id="item-list"></tbody>
                </table>
                <button id="addItemBtn" class="add-item-btn"><i class="fas fa-plus"></i> เพิ่มรายการสินค้า</button>
            </div>
            
            <div class="totals-section">
                 <table class="totals-table">
                     <tbody>
                         <tr> <td>ยอดรวม</td> <td id="subtotal">0.00</td> </tr>
                         <tr> <td>ภาษีมูลค่าเพิ่ม (7%)</td> <td id="vat">0.00</td> </tr>
                         <tr class="grand-total"> <td>ยอดสุทธิ</td> <td id="grandtotal">0.00</td> </tr>
                     </tbody>
                 </table>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // --- DATA SIMULATION for a single store ---
            const database = {
                products: [
                    { id: 'PD001', name: 'โอ่งมังกรลายคราม', unitPrice: 350.00, stock: 25 },
                    { id: 'PD002', name: 'ชุดถ้วยชามเบญจรงค์', unitPrice: 150.00, stock: 48 },
                    { id: 'PD003', name: 'แจกันเซรามิกเคลือบ', unitPrice: 120.00, stock: 120 },
                    { id: 'PD004', name: 'กระถางดินเผา (เล็ก)', unitPrice: 45.00, stock: 250 },
                    { id: 'PD005', name: 'แก้วกาแฟเซรามิก', unitPrice: 50.00, stock: 75 },
                ]
            };

            const addItemBtn = document.getElementById('addItemBtn');
            const itemList = document.getElementById('item-list');
            const createPoBtn = document.getElementById('createPoBtn');

            document.getElementById('poDate').valueAsDate = new Date();

            const getProductById = (id) => database.products.find(p => p.id === id);

            const createRow = () => {
                let options = '<option value="">-- เลือกสินค้า --</option>';
                database.products.forEach(p => {
                    options += `<option value="${p.id}">${p.name}</option>`;
                });

                const row = document.createElement('tr');
                row.classList.add('item-row');
                row.innerHTML = `
                    <td>
                        <select class="form-control product-select">${options}</select>
                        <div class="stock-info"></div>
                    </td>
                    <td><input type="number" class="form-control qty-input" value="1" min="1"></td>
                    <td><input type="number" class="form-control price-input" value="0.00" step="0.01" readonly></td>
                    <td class="text-right total-col">0.00</td>
                    <td><button class="delete-row-btn"><i class="fas fa-trash-alt"></i></button></td>
                `;
                itemList.appendChild(row);
            };
            
            const updateTotals = () => {
                let subtotal = 0;
                document.querySelectorAll('.item-row').forEach(row => {
                    const qty = parseFloat(row.querySelector('.qty-input').value) || 0;
                    const price = parseFloat(row.querySelector('.price-input').value) || 0;
                    const rowTotal = qty * price;
                    row.querySelector('.total-col').textContent = rowTotal.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
                    subtotal += rowTotal;
                });
                
                const vat = subtotal * 0.07;
                const grandtotal = subtotal + vat;

                document.getElementById('subtotal').textContent = subtotal.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
                document.getElementById('vat').textContent = vat.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
                document.getElementById('grandtotal').textContent = grandtotal.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
            };

            // --- Event Listeners ---
            addItemBtn.addEventListener('click', createRow);

            itemList.addEventListener('click', function(e) {
                if (e.target.closest('.delete-row-btn')) {
                    e.target.closest('.item-row').remove();
                    updateTotals();
                }
            });

            itemList.addEventListener('input', e => {
                if (e.target.classList.contains('qty-input')) {
                    updateTotals();
                }
            });
            
            itemList.addEventListener('change', function(e) {
                if (e.target.classList.contains('product-select')) {
                    const selectedProductId = e.target.value;
                    const row = e.target.closest('.item-row');
                    const stockInfoDiv = row.querySelector('.stock-info');
                    const priceInput = row.querySelector('.price-input');
                    
                    if (selectedProductId) {
                        const product = getProductById(selectedProductId);
                        stockInfoDiv.textContent = `(สต็อกปัจจุบัน: ${product.stock})`;
                        priceInput.value = product.unitPrice.toFixed(2);
                        updateTotals(); 
                    } else {
                        stockInfoDiv.textContent = '';
                        priceInput.value = '0.00';
                        updateTotals();
                    }
                }
            });

            createPoBtn.addEventListener('click', function() {
                if (!document.getElementById('supplier').value) { alert('กรุณาเลือกซัพพลายเออร์'); return; }
                if (itemList.rows.length === 0) { alert('กรุณาเพิ่มรายการสินค้าอย่างน้อย 1 รายการ'); return; }
                alert('สร้างใบสั่งซื้อสำเร็จ!');
            });
            
            // Create one starting row
            createRow();
        });
    </script>

</body>
</html>