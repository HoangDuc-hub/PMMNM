<?php
/**
 * Plugin Name: Network Site Stats
 * Description: Hiển thị thống kê nhanh cho Super Admin về các site con trong mạng lưới.
 * Version: 1.0
 * Author: Nguyễn Hoàng Đức
 */

// Ngăn chặn truy cập trực tiếp
if ( ! defined( 'ABSPATH' ) ) exit;

// 1. Tạo Menu trong Network Admin Dashboard
add_action('network_admin_menu', 'nss_add_network_menu');

function nss_add_network_menu() {
    add_menu_page(
        'Network Stats', 
        'Network Stats', 
        'manage_network', 
        'network-site-stats', 
        'nss_render_stats_page', 
        'dashicons-chart-bar', 
        25
    );
}

// 2. Hàm hiển thị giao diện bảng thống kê
function nss_render_stats_page() {
    // Lấy danh sách tất cả các site
    $sites = get_sites(); 
    ?>
    <div class="wrap">
        <h1>Thống kê Mạng lưới (Network Site Stats)</h1>
        <table class="wp-list-table widefat fixed striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Tên Site (Blog Name)</th>
                    <th>Số bài viết (Post Count)</th>
                    <th>Ngày đăng bài mới nhất</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                foreach ( $sites as $site ) : 
                    $blog_id = $site->blog_id;

                    // Chuyển đổi ngữ cảnh sang site con
                    switch_to_blog($blog_id);

                    $blog_details = get_blog_details($blog_id);
                    $post_count = wp_count_posts()->publish; // Chỉ đếm bài đã xuất bản
                    
                    // Lấy ngày bài viết mới nhất
                    $recent_posts = wp_get_recent_posts(array('numberposts' => 1, 'post_status' => 'publish'));
                    $last_post_date = !empty($recent_posts) ? $recent_posts[0]['post_date'] : 'Chưa có bài viết';

                    // Khôi phục lại ngữ cảnh gốc
                    restore_current_blog();
                ?>
                <tr>
                    <td><?php echo $blog_id; ?></td>
                    <td><strong><?php echo $blog_details->blogname; ?></strong></td>
                    <td><?php echo $post_count; ?></td>
                    <td><?php echo $last_post_date; ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php
}