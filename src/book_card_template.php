<?php
// Compute discount percentage
$discountPercent = 0;
if ($book['price'] > 0 && $book['discount_price'] > 0 && $book['discount_price'] < $book['price']) {
    $discountPercent = round((($book['price'] - $book['discount_price']) / $book['price']) * 100);
}
?>
<article class="book-card">
    <a href="book.php?id=<?php echo $book['id']; ?>" style="display:contents;">
        <div class="book-cover-wrapper">
            <?php if ($discountPercent > 0): ?>
                <span class="discount-badge">ลด <?php echo $discountPercent; ?>%</span>
            <?php endif; ?>
            <img src="<?php echo htmlspecialchars($book['image_url'] ?: 'https://images.unsplash.com/photo-1543002588-bfa74002ed7e?auto=format&fit=crop&w=400&q=80'); ?>" 
                 alt="<?php echo htmlspecialchars($book['title']); ?>" 
                 class="book-cover"
                 loading="lazy">
        </div>
        
        <div class="book-info">
            <span class="book-category"><?php echo htmlspecialchars($book['category'] ?: 'ทั่วไป'); ?></span>
            <h3 class="book-title" title="<?php echo htmlspecialchars($book['title']); ?>"><?php echo htmlspecialchars($book['title']); ?></h3>
            <div class="book-author"><?php echo htmlspecialchars($book['author']); ?></div>
            
            <div class="book-rating">
                <span class="star-icon">
                    <?php 
                    $stars = renderStars($book['rating'] ?? 4.5);
                    echo str_replace(['★', '☆', '½'], ['★', '☆', '★'], $stars); // Aesthetic fix
                    ?>
                </span>
                <span>(<?php echo number_format($book['rating'] ?? 4.5, 1); ?>)</span>
            </div>
            
            <div class="book-price-box">
                <?php if ($book['discount_price'] > 0): ?>
                    <span class="price-current">฿<?php echo number_format($book['discount_price'], 2); ?></span>
                    <span class="price-original">฿<?php echo number_format($book['price'], 2); ?></span>
                <?php else: ?>
                    <span class="price-current">฿<?php echo number_format($book['price'], 2); ?></span>
                <?php endif; ?>
            </div>
        </div>
    </a>
</article>
