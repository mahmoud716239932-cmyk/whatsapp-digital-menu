<?php
require 'db.php';
$stmt = $pdo->query("SELECT * FROM products");
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

// ضع رقم واتساب المطعم مع مفتاح الدولة بدون أصفار أو +
$whatsapp_number = "967774319106"; 
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>منيو المطعم الرقمي</title>
    <style>
        * { box-sizing: border-box; font-family: 'Segoe UI', Tahoma, sans-serif; }
        body { background-color: #f4f6f9; margin: 0; padding: 20px 15px 100px; color: #333; }
        .container { max-width: 900px; margin: 0 auto; }
        h2 { text-align: center; color: #2c3e50; margin-bottom: 25px; }
        .grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 15px; }
        .card { background: #fff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 10px rgba(0,0,0,0.08); display: flex; flex-direction: column; justify-content: space-between; }
        .product-img { width: 100%; height: 160px; object-fit: cover; background: #e9ecef; display: block; }
        .card-body { padding: 15px; }
        .badge { background: #e9ecef; color: #555; padding: 4px 10px; border-radius: 20px; font-size: 12px; display: inline-block; margin-bottom: 8px; }
        .card-title { margin: 5px 0; font-size: 18px; color: #111; }
        .price { color: #198754; font-weight: bold; font-size: 16px; margin: 8px 0 15px; }
        .btn-add { width: 100%; padding: 10px; background: #fff; color: #198754; border: 2px solid #198754; border-radius: 8px; font-weight: bold; cursor: pointer; transition: 0.2s; }
        .btn-add:hover { background: #198754; color: #fff; }
        .cart-bar { position: fixed; bottom: 0; left: 0; right: 0; background: #198754; color: white; padding: 15px 20px; display: none; justify-content: space-between; align-items: center; box-shadow: 0 -4px 12px rgba(0,0,0,0.15); z-index: 1000; }
        .btn-whatsapp { background: #fff; color: #198754; border: none; padding: 10px 18px; border-radius: 8px; font-weight: bold; cursor: pointer; font-size: 15px; }
    </style>
</head>
<body>

<div class="container">
    <h2>🍔 قائمة الطعام الرقمية</h2>
    
    <div class="grid">
        <?php foreach ($products as $item): ?>
        <div class="card">
            <img src="<?= htmlspecialchars($item['image']) ?>" class="product-img" alt="صورة الوجبة">
            <div class="card-body">
                <div>
                    <span class="badge"><?= htmlspecialchars($item['category']) ?></span>
                    <h3 class="card-title"><?= htmlspecialchars($item['name']) ?></h3>
                    <div class="price"><?= number_format($item['price']) ?> ريال</div>
                </div>
                <button class="btn-add" onclick="addToCart('<?= htmlspecialchars($item['name']) ?>', <?= $item['price'] ?>)">
                    + أضف للسلة
                </button>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- شريط السلة السفلي -->
<div class="cart-bar" id="cartBar">
    <div>
        <strong>الطلبات: <span id="itemCount">0</span></strong> | 
        <strong>المجموع: <span id="totalPrice">0</span> ريال</strong>
    </div>
    <button class="btn-whatsapp" onclick="sendWhatsApp()">إرسال عبر واتساب 📲</button>
</div>

<script>
    let cart = [];
    let total = 0;

    function addToCart(name, price) {
        cart.push({ name, price });
        total += price;
        document.getElementById('cartBar').style.display = 'flex';
        document.getElementById('itemCount').innerText = cart.length;
        document.getElementById('totalPrice').innerText = total.toLocaleString();
    }

    function sendWhatsApp() {
        if (cart.length === 0) return;
        let message = "مرحباً، أود طلب الوجبات التالية:\n\n";
        cart.forEach((item, index) => {
            message += `${index + 1}- ${item.name} (${item.price} ريال)\n`;
        });
        message += `\n*المجموع الكلي: ${total.toLocaleString()} ريال*`;
        
        let phone = "<?= $whatsapp_number ?>";
        let url = "https://wa.me" + phone + "?text=" + encodeURIComponent(message);

        window.open(url, '_blank');
    }
</script>

</body>
</html>
