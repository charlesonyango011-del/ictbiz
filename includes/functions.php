<?php
// Escape output to prevent XSS. Use on EVERY value printed from the database or user.
function e(?string $text): string {
    return htmlspecialchars($text ?? '', ENT_QUOTES, 'UTF-8');
}

function formatPrice($amount): string {
    return 'KES ' . number_format((float)$amount, 0);
}

function whatsappLink(string $message): string {
    return 'https://wa.me/' . WHATSAPP_NUMBER . '?text=' . rawurlencode($message);
}
