<?php
// ============================================
// Logout Process
// ============================================

session_start();
session_destroy();

header('Location: /personal-web/?page=home');
exit;
?>
