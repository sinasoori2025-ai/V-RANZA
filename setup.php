<?php
require __DIR__.'/config/config.php';
try {
 $server = new PDO('mysql:host='.DB_HOST.';charset=utf8mb4', DB_USER, DB_PASS, [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
 $server->exec('CREATE DATABASE IF NOT EXISTS `'.DB_NAME.'` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
 $pdo = db();
 $sql = file_get_contents(__DIR__.'/database/schema.sql');
 foreach (array_filter(array_map('trim', explode(';', $sql))) as $statement) $pdo->exec($statement);
 $check = $pdo->prepare('SELECT id FROM vzp_admins WHERE username=?'); $check->execute(['SinaSouri']);
 if (!$check->fetch()) {
   $insert = $pdo->prepare('INSERT INTO vzp_admins(username,password_hash) VALUES(?,?)');
   $insert->execute(['SinaSouri', password_hash('1387@1387', PASSWORD_DEFAULT)]);
 }
 $count = (int)$pdo->query('SELECT COUNT(*) FROM vzp_products')->fetchColumn();
 if ($count === 0) {
  $seed = $pdo->prepare('INSERT INTO vzp_products(name_fa,name_en,description_fa,description_en,price,image_url,category,stock,featured) VALUES(?,?,?,?,?,?,?,?,?)');
  $items = [
   ['برگ انجیری','Monstera Deliciosa','گیاهی چشم‌نواز با برگ‌های بزرگ و شکاف‌دار؛ مناسب فضاهای روشن با نور غیرمستقیم.','A sculptural statement plant with iconic split leaves.','1850000','https://images.unsplash.com/photo-1614594975525-e45190c55d0b?auto=format&fit=crop&w=900&q=85','گیاهان آپارتمانی',12,1],
   ['فیکوس لیراتا','Fiddle Leaf Fig','درختچه‌ای شیک با برگ‌های پهن و فرم معماری.','An elegant indoor tree with bold violin-shaped leaves.','2450000','https://images.unsplash.com/photo-1597055181300-e3633a917d3f?auto=format&fit=crop&w=900&q=85','گیاهان آپارتمانی',8,1],
   ['زاموفیلیا','ZZ Plant','گیاهی مقاوم با برگ‌های براق و نگهداری آسان.','A resilient plant with glossy foliage and easy care.','980000','https://images.unsplash.com/photo-1632207691143-643e2a7a4f5b?auto=format&fit=crop&w=900&q=85','گیاهان مقاوم',20,1],
   ['سانسوریا','Snake Plant','فرمی عمودی و مدرن با نیاز آبی کم.','A sculptural, low-maintenance architectural plant.','790000','https://images.unsplash.com/photo-1593691509543-c55fb32e5cee?auto=format&fit=crop&w=900&q=85','گیاهان مقاوم',15,0]
  ];
  foreach($items as $item) $seed->execute($item);
 }
 echo '<!doctype html><meta charset="utf-8"><title>VÉRANZA setup</title><body style="font:16px sans-serif;background:#f3f0e7;padding:50px;color:#183d2d"><h1>VÉRANZA آماده است</h1><p>پایگاه داده و حساب مدیر تنظیم شدند.</p><p><a href="index.php">رفتن به سایت</a> | <a href="admin/login.php">ورود مدیریت</a></p><strong>پس از بررسی، فایل setup.php را حذف کنید.</strong></body>';
} catch(Throwable $ex) { http_response_code(500); echo '<h2>خطا در راه‌اندازی</h2><pre>'.htmlspecialchars($ex->getMessage()).'</pre><p>اطمینان حاصل کنید MySQL در WAMP روشن است و تنظیمات config/config.php درست هستند.</p>'; }
