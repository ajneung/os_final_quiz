<?php
require_once 'db.php';

// Handle Search and Category Filter
$search = isset($_GET['q']) ? trim($_GET['q']) : '';
$category = isset($_GET['cat']) ? trim($_GET['cat']) : '';

// Base Queries
$newReleasesQuery = "SELECT * FROM books ORDER BY created_at DESC LIMIT 6";
$bestsellersQuery = "SELECT * FROM books ORDER BY rating DESC, discount_price ASC LIMIT 10";

// If search or category is active, perform custom filtering
$isFiltered = false;
$filteredBooks = [];
$filterTitle = "ผลลัพธ์การค้นหา";

if ($search !== '' || $category !== '') {
    $isFiltered = true;
    $sql = "SELECT * FROM books WHERE 1=1";
    $params = [];

    if ($search !== '') {
        $sql .= " AND (title LIKE :search OR author LIKE :search OR isbn LIKE :search)";
        $params[':search'] = '%' . $search . '%';
        $filterTitle = "ผลการค้นหาสำหรับ '" . htmlspecialchars($search) . "'";
    }

    if ($category !== '') {
        $sql .= " AND category = :category";
        $params[':category'] = $category;
        $filterTitle = "หมวดหมู่: " . htmlspecialchars($category);
    }

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $filteredBooks = $stmt->fetchAll();
} else {
    // Load Default Buckets
    $newReleases = $pdo->query($newReleasesQuery)->fetchAll();
    $bestsellers = $pdo->query($bestsellersQuery)->fetchAll();
}

// Fetch distinct categories for navigation
$categories = $pdo->query("SELECT DISTINCT category FROM books WHERE category IS NOT NULL ORDER BY category ASC")->fetchAll(PDO::FETCH_COLUMN);

require_once 'helpers.php';
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SE-ED Inspired | คลังหนังสือพรีเมียมออนไลน์</title>
    <meta name="description" content="ค้นพบและเลือกซื้อหนังสือเล่มโปรดของคุณ ได้ที่ SE-ED Inspired ชั้นหนังสือที่ดีที่สุด">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- TOP HEADER -->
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
                    <input type="text" name="q" placeholder="ค้นหาหนังสือ, ชื่อผู้แต่ง, ISBN..." value="<?php echo htmlspecialchars($search); ?>">
                    <?php if ($category): ?>
                        <input type="hidden" name="cat" value="<?php echo htmlspecialchars($category); ?>">
                    <?php endif; ?>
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

    <!-- Navigation / Categories Bar -->
    <nav class="nav-bar">
        <div class="container">
            <ul class="nav-links">
                <li><a href="index.php" class="<?php echo (!$category && !$search) ? 'active' : ''; ?>">หน้าแรก</a></li>
                <?php foreach ($categories as $cat): ?>
                    <li>
                        <a href="index.php?cat=<?php echo urlencode($cat); ?>" class="<?php echo ($category === $cat) ? 'active' : ''; ?>">
                            <?php echo htmlspecialchars($cat); ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </nav>
</header>

<main class="container">

    <?php if (!$isFiltered): ?>
        <!-- HERO BANNER -->
        <section class="hero-section">
            <div class="hero-banner">
                <div class="hero-content">
                    <h1>อ่านต่อไม่รอแล้วนะ!<br>เติมความรู้กับเทรนด์ปี 2026</h1>
                    <p>พบกับคอลเลกชันหนังสือใหม่ลดแรงสูงสุด 15% ทั่วประเทศ จัดส่งไวถึงบ้านคุณ</p>
                    <a href="#new-releases" class="hero-btn">ช้อปเลยวันนี้</a>
                </div>
                <div class="hero-image">
                    <!-- Abstract representations via shapes and depth for premium aesthetic -->
                    <div style="width: 280px; height: 350px; background: rgba(255,255,255,0.1); border-radius: 15px; backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.2); display:flex; align-items:center; justify-content:center; font-size: 5rem; transform: rotate(5deg); box-shadow: 0 20px 40px rgba(0,0,0,0.3);">📚</div>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <!-- DYNAMIC CONTENT RENDER -->
    <?php if ($isFiltered): ?>
        
        <section id="filtered-results">
            <div class="section-header">
                <h2 class="section-title"><?php echo $filterTitle; ?></h2>
                <a href="index.php" class="view-all">ล้างตัวกรอง</a>
            </div>
            
            <?php if (count($filteredBooks) > 0): ?>
                <div class="book-grid">
                    <?php foreach ($filteredBooks as $book): ?>
                        <?php include 'book_card_template.php'; ?>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div style="text-align: center; padding: 50px 0; color: var(--text-light);">
                    <span style="font-size: 4rem;">🔍</span>
                    <h3 style="margin-top: 20px; font-size: 1.5rem;">ไม่พบข้อมูลหนังสือที่คุณค้นหา</h3>
                    <p style="margin-top: 10px;">กรุณาลองค้นหาด้วยคำสำคัญอื่น หรือเลือกดูหมวดหมู่อื่นแทน</p>
                </div>
            <?php endif; ?>
        </section>

    <?php else: ?>

        <!-- 1. NEW RELEASES SECTION -->
        <section id="new-releases">
            <div class="section-header">
                <h2 class="section-title">หนังสือออกใหม่ / New Releases</h2>
                <span class="view-all">ดูทั้งหมด</span>
            </div>
            <div class="book-grid">
                <?php foreach ($newReleases as $book): ?>
                    <?php include 'book_card_template.php'; ?>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- Promotional Feature Panel -->
        <div style="background: linear-gradient(to right, #D02027, #E52E35); border-radius: 12px; padding: 30px; color: white; margin: 40px 0; display:flex; justify-content: space-between; align-items:center; box-shadow: var(--box-shadow-md);">
            <div>
                <h3 style="font-size: 1.5rem; font-weight:700;">สมัครสมาชิก SE-ED Inspired วันนี้!</h3>
                <p style="opacity: 0.9; font-size: 0.95rem; margin-top: 5px;">รับฟรีคูปองส่วนลด 100 บาท พร้อมสิทธิส่งฟรีไม่มีขั้นต่ำในออเดอร์แรก</p>
            </div>
            <button style="background:#FFF; color: var(--primary-color); font-weight: 700; border:none; border-radius: 30px; padding: 12px 24px; cursor:pointer;">สมัครเลย</button>
        </div>

        <!-- 2. BESTSELLERS SECTION -->
        <section id="bestsellers">
            <div class="section-header">
                <h2 class="section-title">หนังสือขายดีอันดับยอดนิยม</h2>
                <span class="view-all">ดูอันดับทั้งหมด</span>
            </div>
            <div class="book-grid">
                <?php foreach ($bestsellers as $book): ?>
                    <?php include 'book_card_template.php'; ?>
                <?php endforeach; ?>
            </div>
        </section>

    <?php endif; ?>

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
