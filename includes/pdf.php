<?php
if(!defined('ABSPATH')) exit;

function br_generate_pdf_and_attach($reservation_id){
    $name=get_post_meta($reservation_id,'client_name',true);
    $email=get_post_meta($reservation_id,'client_email',true);
    $phone=get_post_meta($reservation_id,'client_phone',true);
    $start=get_post_meta($reservation_id,'start_date',true);
    $end=get_post_meta($reservation_id,'end_date',true);
    $room_id=get_post_meta($reservation_id,'room_id',true);

    $content="Réservation\nNom: $name\nEmail: $email\nTéléphone: $phone\nRoom: $room_id\nDates: $start -> $end\n";

    // Fichier texte temporaire
    $pdf_file=BR_PATH.'tmp/reservation_'.$reservation_id.'.txt';
    if(!file_exists(dirname($pdf_file))) wp_mkdir_p(dirname($pdf_file));
    file_put_contents($pdf_file, $content);
    return $pdf_file;
}
