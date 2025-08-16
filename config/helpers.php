<?php
function e($str) { return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8'); }

function slugify($text) {
    $text = preg_replace('~[\p{Pd}\s]+~u', '-', trim($text));
    $text = preg_replace('~[^\pL\pN\-]+~u', '', $text);
    $text = trim($text, '-');
    $text = mb_strtolower($text, 'UTF-8');
    return $text ?: bin2hex(random_bytes(4));
}

function redirect($url) {
    header("Location: {$url}");
    exit;
}

function flash($key, $msg=null) {
    if (session_status() === PHP_SESSION_NONE) { session_start(); }
    if ($msg !== null) { $_SESSION['flash'][$key] = $msg; return; }
    $m = $_SESSION['flash'][$key] ?? null;
    if ($m) unset($_SESSION['flash'][$key]);
    return $m;
}
?>
