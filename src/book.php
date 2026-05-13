<?php
require_once 'db.php';

require_once 'helpers.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id <= 0) {
    header('Location: index.php');
    exit;
}

// Fetch Book Details
$stmt = $pdo->prepare("SELECT * FROM books WHERE id = :id");
$stmt->execute([':id' => $id]);
$book = $stmt->fetch();

if (!$book) {
    die("<h1>404 - ไม่พบหนังสือเล่มนี้ในระบบ</h1><p><a href='index.php'>กลับหน้าแรก</a></p>");
}

// Fetch Recommended (Same Category, excluding current)
$recStmt = $pdo->prepare("SELECT * FROM books WHERE category = :cat AND id != :id ORDER BY RAND() LIMIT 4");
$recStmt->execute([':cat' => $book['category'], ':id' => $book['id']]);
$recommendations = $recStmt->fetchAll();

// If no recommendations in same category, pull random from all
if (count($recommendations) == 0) {
    $recStmt = $pdo->prepare("SELECT * FROM books WHERE id != :id ORDER BY RAND() LIMIT 4");
    $recStmt->execute([':id' => $book['id']]);
    $recommendations = $recStmt->fetchAll();
}

// Calculation Helpers
$hasDiscount = ($book['discount_price'] > 0 && $book['discount_price'] < $book['price']);
$savingAmount = $hasDiscount ? ($book['price'] - $book['discount_price']) : 0;
$discountPercent = $hasDiscount ? round(($savingAmount / $book['price']) * 100) : 0;
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($book['title']); ?> | SE-ED Inspired</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- HEADER (Same as index) -->
<header>
    <div class="top-bar">
        <div class="container">
            <div>ยินดีต้อนรับสู่ SE-ED Inspired Bookshelf</div>
            <div style="display:flex; gap: 20px;">
                <span>ติดต่อสอบถาม: 0-2123-4567</span>
                <a href="#" style="color:#FFF;">ช่วยเหลือ</a>
            </div>
        </div>
    </div>
    
    <div class="main-header">
        <div class="container">
            <div class="logo">
                <a href="index.php">SE-ED<span>.Inspired</span></a>
            </div>
            
            <div class="search-wrapper">
                <form action="index.php" method="GET" class="search-form">
                    <input type="text" name="q" placeholder="ค้นหาหนังสือ, ชื่อผู้แต่ง, ISBN...">
                    <button type="submit">ค้นหา</button>
                </form>
            </div>
            
            <div class="header-actions">
                <div class="action-item">
                    <span class="action-icon">🛒</span>
                    <span>ตะกร้าสินค้า</span>
                </div>
                <div class="action-item">
                    <span class="action-icon">👤</span>
                    <span>เข้าสู่ระบบ</span>
                </div>
            </div>
        </div>
    </div>
</header>

<main class="container">

    <!-- BREADCRUMB -->
    <nav class="breadcrumb">
        <a href="index.php">หน้าหลัก</a>
        <span>&gt;</span>
        <a href="index.php?cat=<?php echo urlencode($book['category']); ?>"><?php echo htmlspecialchars($book['category']); ?></a>
        <span>&gt;</span>
        <span style="color: var(--text-main); font-weight: 500;"><?php echo htmlspecialchars($book['title']); ?></span>
    </nav>

    <!-- BOOK DETAIL WORKSPACE -->
    <div class="book-detail-container">
        
        <!-- Left Side: Coverage & Visuals -->
        <div class="detail-image-column">
            <div class="detail-cover-wrapper">
                <img src="<?php echo htmlspecialchars($book['image_url']); ?>" alt="<?php echo htmlspecialchars($book['title']); ?>">
            </div>
            <div style="text-align:center; color:var(--text-light); font-size:0.9rem; background: #F1F5F9; padding:10px; border-radius:8px;">
                🔒 รับประกันคุณภาพสินค้า 100%
            </div>
        </div>

        <!-- Right Side: Metainfo & Purchase Box -->
        <div class="detail-info-column">
            
            <span style="background: var(--secondary-color); color: #FFF; padding: 4px 12px; border-radius: 4px; font-size: 0.75rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 10px; display: inline-block;">
                <?php echo htmlspecialchars($book['category']); ?>
            </span>

            <h1><?php echo htmlspecialchars($book['title']); ?></h1>
            
            <div class="detail-metadata">
                <span class="meta-item">ผู้เขียน: <strong><?php echo htmlspecialchars($book['author']); ?></strong></span>
                <span class="meta-item">สำนักพิมพ์: <strong><?php echo htmlspecialchars($book['publisher']); ?></strong></span>
                <span class="meta-item">
                    เรตติ้ง: 
                    <span style="color: var(--accent-color);">
                        <?php echo renderStars($book['rating']); ?>
                    </span> 
                    (<?php echo number_format($book['rating'], 1); ?>)
                </span>
            </div>

            <!-- Price Card -->
            <div class="price-card">
                <div class="price-details">
                    <div class="label">ราคาโปรโมชั่นออนไลน์</div>
                    <div>
                        <?php if ($hasDiscount): ?>
                            <span class="detail-price-current">฿<?php echo number_format($book['discount_price'], 2); ?></span>
                            <span class="detail-price-original">฿<?php echo number_format($book['price'], 2); ?></span>
                        <?php else: ?>
                            <span class="detail-price-current">฿<?php echo number_format($book['price'], 2); ?></span>
                        <?php endif; ?>
                    </div>
                    <?php if ($hasDiscount): ?>
                        <div class="detail-save-tag">
                            ประหยัดทันที ฿<?php echo number_format($savingAmount, 2); ?> (ลด <?php echo $discountPercent; ?>%)
                        </div>
                    <?php endif; ?>
                </div>
                <div style="text-align: right; color: var(--success-color); font-weight:600; font-size: 0.95rem;">
                    ✅ มีสินค้าพร้อมจัดส่ง
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="action-buttons">
                <button class="btn btn-primary">🛒 ใส่ตะกร้าสินค้า</button>
                <button class="btn btn-secondary">❤️ รายการโปรด</button>
            </div>

            <!-- Synopsis / Description -->
            <div class="synopsis-section">
                <h3 class="synopsis-title">รายละเอียดหนังสือ / เรื่องย่อ</h3>
                <div class="synopsis-content">
                    <?php 
                    echo !empty($book['description']) 
                        ? htmlspecialchars($book['description']) 
                        : "ขออภัย ยังไม่มีเรื่องย่อหรือรายละเอียดบรรยายประกอบสำหรับหนังสือเรื่องนี้ในระบบขณะนี้"; 
                    ?>
                </div>
            </div>

            <!-- Specs Specs Grid -->
            <div class="specs-grid">
                <div class="spec-row">
                    <span class="spec-label">รหัสสินค้า (ISBN)</span>
                    <span class="spec-value"><?php echo htmlspecialchars($book['isbn']); ?></span>
                </div>
                <div class="spec-row">
                    <span class="spec-label">ชนิดปก</span>
                    <span class="spec-value"><?php echo htmlspecialchars($book['binding_type'] ?? 'ปกอ่อน'); ?></span>
                </div>
                <div class="spec-row">
                    <span class="spec-label">จำนวนหน้า</span>
                    <span class="spec-value"><?php echo htmlspecialchars($book['pages'] ?? 'ไม่ระบุ'); ?> หน้า</span>
                </div>
                <div class="spec-row">
                    <span class="spec-label">ปีที่พิมพ์</span>
                    <span class="spec-value">2025 - 2026</span>
                </div>
            </div>

        </div>
    </div>

    <!-- RELATED RECOMMENDATION SECTION -->
    <section style="margin-top: 50px;">
        <div class="section-header">
            <h2 class="section-title">ลูกค้าที่ดูสินค้านี้ ยังสนใจสินค้าเหล่านี้ด้วย</h2>
        </div>
        <div class="book-grid">
            <?php foreach ($recommendations as $book): ?>
                <?php 
                // Re-inject card template scope
                // Make sure function from card_template.php operates on local $book
                include 'book_card_template.php'; 
                ?>
            <?php endforeach; ?>
        </div>
    </section>

</main>

<!-- FOOTER -->
<footer>
    <div class="container">
        <div class="footer-content">
            <div class="footer-brand">
                <h3>SE-ED.Inspired</h3>
                <p>ความรู้ไม่มีที่สิ้นสุด ส่งเสริมสังคมการอ่านด้วยหนังสือคุณภาพและบริการระดับพรีเมียมที่คุณไว้วางใจได้</p>
            </div>
            <div class="footer-column">
                <h4>เกี่ยวกับเรา</h4>
                <ul>
                    <li><a href="#">เกี่ยวกับบริษัท</a></li>
                    <li><a href="#">ร่วมงานกับเรา</a></li>
                    <li><a href="#">ข่าวสารประชาสัมพันธ์</a></li>
                </ul>
            </div>
            <div class="footer-column">
                <h4>ช่วยเหลือ</h4>
                <ul>
                    <li><a href="#">การสั่งซื้อสินค้า</a></li>
                    <li><a href="#">การชำระเงิน</a></li>
                    <li><a href="#">การเปลี่ยนและคืนสินค้า</a></li>
                </ul>
            </div>
            <div class="footer-column">
                <h4>ติดตามเรา</h4>
                <ul>
                    <li><a href="#">Facebook</a></li>
                    <li><a href="#">Line Official</a></li>
                    <li><a href="#">Twitter (X)</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            &copy; 2026 OS Final Quiz Project - SE-ED Inspired Bookshelf Simulator. All rights reserved.
        </div>
    </div>
</footer>

</body>
</html>
