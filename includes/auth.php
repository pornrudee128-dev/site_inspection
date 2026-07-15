<?php
// ==========================================
// ฟังก์ชันช่วยเหลือเกี่ยวกับ session / สิทธิ์ผู้ใช้
// ==========================================
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function isLoggedIn(): bool {
    return isset($_SESSION['user_id']);
}

function currentRole(): ?string {
    return $_SESSION['role'] ?? null;
}

function requireLogin(): void {
    if (!isLoggedIn()) {
        header('Location: index.php');
        exit;
    }
}

function requireRole(string $role): void {
    requireLogin();
    if (currentRole() !== $role) {
        header('Location: index.php');
        exit;
    }
}

// ป้องกัน XSS ตอน echo ค่า
function e($str): string
{
    return htmlspecialchars((string)($str ?? ''), ENT_QUOTES, 'UTF-8');
}

