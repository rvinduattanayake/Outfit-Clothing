<?php
/*
 * Product discount helpers (included by db.php).
 *
 * products.discount holds a whole-number percentage (0 = no discount).
 * products.price always keeps the ORIGINAL price; the discounted price is
 * calculated from it, so removing a discount restores the original price.
 */

const MAX_DISCOUNT = 90;

// One-time schema update: add the discount column if this database doesn't have it yet.
function ensure_discount_column(mysqli $conn) {
    $check = $conn->query("SHOW COLUMNS FROM products LIKE 'discount'");
    if ($check && $check->num_rows === 0) {
        $conn->query("ALTER TABLE products ADD COLUMN discount TINYINT UNSIGNED NOT NULL DEFAULT 0 AFTER price");
    }
}

// Clamp any submitted value to a whole percentage between 0 and MAX_DISCOUNT.
function clean_discount($value) {
    return max(0, min(MAX_DISCOUNT, (int)round((float)$value)));
}

function product_discount(array $row) {
    return clean_discount($row['discount'] ?? 0);
}

// Price after the discount, rounded to 2 decimals.
function final_price(array $row) {
    return round((float)$row['price'] * (100 - product_discount($row)) / 100, 2);
}

function format_price($amount, $currency = 'Rs. ') {
    return $currency . number_format((float)$amount, 2);
}

// Price markup for product cards: the old price struck through next to the new one.
function price_html(array $row, $currency = 'Rs. ') {
    if (product_discount($row) === 0) {
        return '<div class="price">' . htmlspecialchars(format_price($row['price'], $currency)) . '</div>';
    }
    return '<div class="price">'
         . '<span class="price-old">' . htmlspecialchars(format_price($row['price'], $currency)) . '</span> '
         . '<span class="price-new">' . htmlspecialchars(format_price(final_price($row), $currency)) . '</span>'
         . '</div>';
}

// "20% OFF" badge, or nothing when there is no discount.
function discount_badge(array $row) {
    $d = product_discount($row);
    return $d > 0 ? '<span class="discount-badge">' . $d . '% OFF</span>' : '';
}

// Profile icon in the shop nav. The admin has no customer account, so is labelled "Admin".
function profile_nav_link() {
    if (isset($_SESSION['admin'])) {
        return '<a href="profile.php" title="Admin profile" style="white-space:nowrap"><i class="fa fa-user-shield"></i> Admin</a>';
    }
    if (isset($_SESSION['user_id'])) {
        return '<a href="profile.php" title="My profile"><i class="fa fa-user"></i></a>';
    }
    return '<a href="login.php" title="Log in"><i class="fa fa-user"></i></a>';
}
