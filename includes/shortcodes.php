<?php
if (!defined('ABSPATH')) exit;

/**
 * Shortcode : calendrier de disponibilité
 * Usage : [br_availability id="123"]
 */
function br_availability_shortcode($atts){
    $atts = shortcode_atts(['id' => 0], $atts, 'br_availability');
    $room_id = intval($atts['id']);
    if(!$room_id) return '';

    ob_start();
    include BR_PATH . 'templates/calendar.php';
    return ob_get_clean();
}
add_shortcode('br_availability','br_availability_shortcode');

/**
 * Shortcode : formulaire de réservation
 * Usage : [br_booking_form id="123"]
 */
function br_booking_form_shortcode($atts){
    $atts = shortcode_atts(['id' => 0], $atts, 'br_booking_form');
    $room_id = intval($atts['id']);
    if(!$room_id) return '';

    ob_start();
    include BR_PATH . 'templates/booking-form.php';
    return ob_get_clean();
}
add_shortcode('br_booking_form','br_booking_form_shortcode');
