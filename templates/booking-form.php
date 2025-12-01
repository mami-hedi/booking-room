<form class="br-booking-form" method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
    <?php wp_nonce_field('br_submit_booking','br_booking_nonce'); ?>
    <input type="hidden" name="action" value="br_submit_booking">
    <input type="hidden" name="room_id" value="<?php echo esc_attr($room_id); ?>">

    <p><label>Nom complet<br><input type="text" name="client_name" required></label></p>
    <p><label>Email<br><input type="email" name="client_email" required></label></p>
    <p><label>Téléphone<br><input type="text" name="client_phone"></label></p>
    <p><label>Date d'arrivée<br><input type="date" name="start_date" required></label></p>
    <p><label>Date de départ<br><input type="date" name="end_date" required></label></p>
    <p><label>Message<br><textarea name="message"></textarea></label></p>
    <p><button type="submit">Réserver</button></p>
</form>
