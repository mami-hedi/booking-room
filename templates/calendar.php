<?php
if ( ! defined('ABSPATH') ) exit;

// Assure-toi d’avoir l’ID de la chambre
if ( empty($room_id) ) return;
?>

<div id="br-calendar-<?php echo esc_attr($room_id); ?>" class="br-calendar" data-room="<?php echo esc_attr($room_id); ?>"></div>
