<?php
// Shared UI Helpers

if (!function_exists('renderStars')) {
    function renderStars($rating) {
        $stars = '';
        $fullStars = floor($rating);
        $halfStar = ($rating - $fullStars) >= 0.5;
        
        for ($i = 1; $i <= 5; $i++) {
            if ($i <= $fullStars) {
                $stars .= '★';
            } elseif ($i == $fullStars + 1 && $halfStar) {
                $stars .= '★'; // Render as full for simplified aesthetic match
            } else {
                $stars .= '☆';
            }
        }
        return $stars;
    }
}
?>
