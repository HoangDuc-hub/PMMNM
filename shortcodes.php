<?php
if ( ! defined( 'ABSPATH' ) ) exit;

add_shortcode( 'lp_course_info', 'zenovum_course_info_shortcode' );
function zenovum_course_info_shortcode( $atts ) {
    $atts = shortcode_atts( array( 'id' => get_the_ID() ), $atts, 'lp_course_info' );
    $course_id = $atts['id'];
    $course = learn_press_get_course( $course_id );

    if ( ! $course ) return "Không tìm thấy khóa học.";

    // 1. Lấy số lượng bài học
    $lessons = $course->get_items( 'lp_lesson' );
    $count_lessons = count( $lessons );

    // 2. Lấy tổng thời gian
    $duration = $course->get_duration();

    // 3. Trạng thái người dùng
    $user = learn_press_get_current_user();
    $status = "Chưa đăng ký";
    
    if ( $user->has_finished_course( $course_id ) ) {
        $status = "<span style='color:green;'>Đã hoàn thành</span>";
    } elseif ( $user->has_enrolled_course( $course_id ) ) {
        $status = "<span style='color:orange;'>Đã đăng ký (Đang học)</span>";
    }

    $output = "<div class='zenovum-course-stats'>";
    $output .= "<ul>";
    $output .= "<li><strong>Số bài học:</strong> {$count_lessons}</li>";
    $output .= "<li><strong>Thời lượng:</strong> {$duration}</li>";
    $output .= "<li><strong>Trạng thái của bạn:</strong> {$status}</li>";
    $output .= "</ul>";
    $output .= "</div>";

    return $output;
}