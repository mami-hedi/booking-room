<?php
/**
 * Plugin Name: Booking Room
 * Description: Plugin interne de réservation — chambres, disponibilité, formulaire, PDF, iCal, synchronisation.
 * Version: 1.0.0
 * Author: MH Digital Solution
 * Text Domain: booking-room
 */

if ( ! defined('ABSPATH') ) exit;

define('BR_PATH', plugin_dir_path(__FILE__));
define('BR_URL', plugin_dir_url(__FILE__));

// === INCLUDES ===
require_once BR_PATH . 'includes/cpt-room.php';
require_once BR_PATH . 'includes/cpt-reservation.php';
require_once BR_PATH . 'includes/shortcodes.php';
require_once BR_PATH . 'includes/form-handler.php';
require_once BR_PATH . 'includes/ajax.php';
require_once BR_PATH . 'includes/ical.php';
require_once BR_PATH . 'includes/pdf.php';

// === ACTIVATION ===
function br_activate_plugin() { }
register_activation_hook(__FILE__, 'br_activate_plugin');

// === CSS & JS ===
function br_enqueue_scripts() {
    wp_enqueue_style('br-style', BR_URL . 'assets/css/style.css', [], '1.0');

    // FullCalendar CSS/JS
    wp_enqueue_style('fullcalendar-css','https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/main.min.css',[], '6.1.8');
    wp_enqueue_script('fullcalendar-js','https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/main.min.js', ['jquery'], '6.1.8', true);

    // Calendar JS (dépend de FullCalendar)
    wp_enqueue_script(
        'br-calendar',
        BR_URL . 'assets/js/calendar.js',
        ['jquery','fullcalendar-js'],
        '1.0',
        true
    );

    // Passer l’URL Ajax à JS
    wp_localize_script('br-calendar', 'br_ajax', [
        'url' => admin_url('admin-ajax.php')
    ]);
}
add_action('wp_enqueue_scripts', 'br_enqueue_scripts');

// === ADMIN MENU ===
function br_admin_menu() {
    add_menu_page(
        'Réservations',
        'Réservations',
        'manage_options',
        'br-reservations',
        'br_admin_reservations_page',
        'dashicons-calendar-alt',
        25
    );
}
add_action('admin_menu', 'br_admin_menu');

function br_admin_reservations_page() {
    echo '<div class="wrap"><h1>Réservations</h1>';
    echo '<p>La liste des réservations sera affichée ici.</p>';
    echo '</div>';
}
