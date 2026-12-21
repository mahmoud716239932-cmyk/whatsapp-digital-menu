<?php
session_start();
require 'db.php';

// كلمة المرور الخاصة بلوحة التحكم (يمكنك تغييرها لأي رقم تريده)
$admin_pass = "716239932";

if (isset($_POST['login'])) {
    if ($_POST['password'] === $admin_pass) {
        $_SESSION['logged_in'] = true;
    } else {
        $error = "كلمة المرور غير صحيحة!";
    }
}

if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: admin.php");
    exit;
}

if (!isset($_SESSION['logged_in'])):
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل دخول الإدارة</title>
    <style>
        body { font-family: Tahoma, sans-serif; background: #f4f6f9; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .login-box { background: #fff; padding: 30px; border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); width: 320px; text-align: center; }
        input { width: 100%; padding: 10px; margin: 15px 0; border: 1px solid #ccc; border-radius: 8px; box-sizing: border-box; }
        button { width: 100%; padding: 10px; background: #198754; color: #fff; border: none; border-radius: 8px; font-weight: bold; cursor: pointer; }
        .err { color: red; font-size: 14px; }
    </style>
</head>
<body>
    <div class="login-box">
        <h3>🔒 دخول لوحة التحكم</h3>
        <?php if(isset($error)) echo "<p class='err'>$error</p>"; ?>
        <form method="POST">
            <input type="password" name="password" placeholder="أدخل كلمة المرور" required>
            <button type="submit" name="login">دخول</button>
        </form>
    </div>
</body>
</html>
<?php exit; endif; ?>
<?php
// إضافة وجبة جديدة مع رفع الصورة


// إضافة وجبة جديدة مع رفع الصورة
if (isset($_POST['add_product'])) {
    $name = $_POST['name'];
    $category = $_POST['category'];
    $price = $_POST['price'];
    $image_path = '';

    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $filename = time() . '.' . $ext;
        $target = 'uploads/' . $filename;
        if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
            $image_path = $target;
        }
    }

    $stmt = $pdo->prepare("INSERT INTO products (name, category, price, image) VALUES (?, ?, ?, ?)");
    $stmt->execute([$name, $category, $price, $image_path]);
    header("Location: admin.php");
    exit;
}

// حذف وجبة
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: admin.php");
    exit;
}

$products = $pdo->query("SELECT * FROM products ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة تحكم المطعم</title>
    <style>
        * { box-sizing: border-box; font-family: 'Segoe UI', Tahoma, sans-serif; }
        body { background: #f4f6f9; margin: 0; padding: 20px; color: #333; }
        .container { max-width: 800px; margin: 0 auto; background: #fff; padding: 25px; border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.08); }
        h2 { margin-top: 0; color: #2c3e50; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input, select { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 8px; }
        .btn-save { background: #198754; color: #fff; border: none; padding: 12px 20px; border-radius: 8px; font-weight: bold; cursor: pointer; width: 100%; font-size: 16px; }
        table { width: 100%; border-collapse: collapse; margin-top: 25px; }
        th, td { padding: 12px; border-bottom: 1px solid #eee; text-align: right; }
        th { background: #f8f9fa; }
        .thumb { width: 50px; height: 50px; object-fit: cover; border-radius: 6px; background: #eee; }
        .btn-del { background: #dc3545; color: #fff; text-decoration: none; padding: 6px 12px; border-radius: 6px; font-size: 13px; }
        .top-link { display: inline-block; margin-bottom: 15px; color: #198754; text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>

<div class="container">
    <a href="index.php" class="top-link">← عرض صفحة المنيو للزبائن</a>
    <h2>⚙️ لوحة تحكم إدارة الوجبات</h2>
    
    <form method="POST" enctype="multipart/form-data">
        <div class="form-group">
            <label>اسم الوجبة:</label>
            <input type="text" name="name" required placeholder="مثال: بيتزا مارجريتا">
        </div>
        <div class="form-group">
            <label>القسم:</label>
            <select name="category">
                <option value="وجبات سريعة">وجبات سريعة</option>
                <option value="مشويات">مشويات</option>
                <option value="عصائر ومشروبات">عصائر ومشروبات</option>
                <option value="حلويات">حلويات</option>
            </select>
        </div>
        <div class="form-group">
            <label>السعر (ريال):</label>
            <input type="number" name="price" required placeholder="مثال: 2000">
        </div>
        <div class="form-group">
            <label>صورة الوجبة (من جهازك):</label>
            <input type="file" name="image" accept="image/*" required>
        </div>
        <button type="submit" name="add_product" class="btn-save">+ حفظ وإضافة الوجبة</button>
    </form>

    <table>
        <thead>
            <tr>
                <th>الصورة</th>
                <th>اسم الوجبة</th>
                <th>القسم</th>
                <th>السعر</th>
                <th>إجراء</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($products as $p): ?>
            <tr>
                <td><img src="<?= htmlspecialchars($p['image']) ?>" class="thumb"></td>
                <td><?= htmlspecialchars($p['name']) ?></td>
                <td><?= htmlspecialchars($p['category']) ?></td>
                <td><?= number_format($p['price']) ?> ريال</td>
                <td><a href="?delete=<?= $p['id'] ?>" class="btn-del" onclick="return confirm('هل أنت متأكد من الحذف؟')">حذف</a></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

</body>
</html>
