<?php
if ( ! defined( 'ABSPATH' ) ) exit;

add_action('wp_body_open', 'lp_custom_notification_bar');
function lp_custom_notification_bar() {
    if ( is_post_type_archive('lp_course') || is_singular('lp_course') || is_singular('lp_lesson') ) {
        if ( is_user_logged_in() ) {
            $current_user = wp_get_current_user();
            $display_name = $current_user->display_name;
            $message = "Chào <strong>{$display_name}</strong>, bạn đã sẵn sàng bắt đầu bài học hôm nay chưa?";
            $class = "logged-in";
        } else {
            $login_url = wp_login_url( get_permalink() );
            $message = "<a href='{$login_url}'>Đăng nhập</a> để lưu tiến độ học tập!";
            $class = "guest";
        }
        echo '<div id="lp-custom-notification" class="'.$class.'">' . $message . '</div>';
    }
}