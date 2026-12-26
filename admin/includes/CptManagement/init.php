<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Initialize the modernized OOP CPT Manager
if ( file_exists( __DIR__ . '/CptManager.php' ) ) {
    require_once __DIR__ . '/CptManager.php';
    new \Zamhb\Admin\CptManagement\CptManager();
}
