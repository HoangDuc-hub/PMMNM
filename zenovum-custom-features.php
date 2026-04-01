<?php
/**
 * Plugin Name: Zenovum Custom Features
 * Description: Tùy biến thông báo, Shortcode thống kê và Style cho LearnPress.
 * Version: 1.0
 * Author: Nguyễn Hoàng Đức
 */

if ( ! defined( 'ABSPATH' ) ) exit;

// Định nghĩa đường dẫn để dễ gọi file
define( 'ZENOVUM_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'ZENOVUM_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

// 1. Nhúng File Thông báo (Yêu cầu 1)
require_once ZENOVUM_PLUGIN_DIR . 'includes/notification.php';

// 2. Nhúng File Shortcodes (Yêu cầu 2)
require_once ZENOVUM_PLUGIN_DIR . 'includes/shortcodes.php';

// 3. Nhúng File CSS (Yêu cầu 3)
add_action( 'wp_enqueue_scripts', 'zenovum_enqueue_styles' );
function zenovum_enqueue_styles() {
    wp_enqueue_style( 'zenovum-custom-style', ZENOVUM_PLUGIN_URL . 'assets/css/custom-style.css' );
}