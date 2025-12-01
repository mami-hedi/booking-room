<?php
if (!defined('ABSPATH')) exit;

/**
 * Shortcode : Calendrier de disponibilité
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
 * Shortcode : Formulaire de réservation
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


/**
 * Nouveau : Formulaire de disponibilité
 * Usage : [br_availability_form id="123"]
 */
function br_availability_form_shortcode($atts) {
    $atts = shortcode_atts(['id' => 0], $atts, 'br_availability_form');

    // Récupère l'ID de la chambre automatiquement si non fourni
    $room_id = $atts['id'] ? intval($atts['id']) : get_the_ID();
    if (!$room_id) return '';

    ob_start();
    ?>
    <form method="post" class="br-availability-form">

        <input type="hidden" name="room_id" value="<?php echo $room_id; ?>">

        <label>Date d'arrivée :</label>
        <input type="date" name="arrival" required>

        <label>Date de départ :</label>
        <input type="date" name="departure" required>

        <button type="submit">Vérifier la disponibilité</button>

    </form>
    <?php
    return ob_get_clean();
}
add_shortcode('br_availability_form','br_availability_form_shortcode');


/**
 * ➤ Injection automatique dans chaque chambre (CPT : br_room)
 */
function br_auto_display_in_room($content){
    if (!is_singular('br_room')) return $content;

    $room_id = get_the_ID();

    $calendar = do_shortcode('[br_availability id="'. $room_id .'"]');
    $availability_form = do_shortcode('[br_availability_form id="'. $room_id .'"]');
    $booking_form = do_shortcode('[br_booking_form id="'. $room_id .'"]');

    return $content . $calendar . $availability_form . $booking_form;
}
add_filter('the_content', 'br_auto_display_in_room');
