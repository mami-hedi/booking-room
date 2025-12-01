<?php
if (!defined('ABSPATH')) exit;

// Actions pour utilisateurs connectés et non-connectés
add_action('admin_post_nopriv_br_submit_booking','br_handle_booking');
add_action('admin_post_br_submit_booking','br_handle_booking');

function br_handle_booking(){
    if(!isset($_POST['br_booking_nonce']) || !wp_verify_nonce($_POST['br_booking_nonce'],'br_submit_booking')){
        wp_die('Nonce check failed');
    }

    $room_id = intval($_POST['room_id'] ?? 0);
    $name = sanitize_text_field($_POST['client_name'] ?? '');
    $email = sanitize_email($_POST['client_email'] ?? '');
    $phone = sanitize_text_field($_POST['client_phone'] ?? '');
    $start = sanitize_text_field($_POST['start_date'] ?? '');
    $end = sanitize_text_field($_POST['end_date'] ?? '');
    $message = wp_kses_post($_POST['message'] ?? '');

    if(!$room_id || !$name || !$email || !$start || !$end){
        wp_safe_redirect(wp_get_referer() ?: home_url());
        exit;
    }

    // Vérifier disponibilité
    if(br_check_availability($room_id,$start,$end)){
        wp_redirect(add_query_arg('br_error','dates_unavailable', wp_get_referer() ?: home_url()));
        exit;
    }

    // Créer la réservation
    $res_id = wp_insert_post([
        'post_type' => 'br_reservation',
        'post_title' => 'Réservation ' . $name . ' - ' . $room_id . ' - ' . $start,
        'post_status' => 'publish'
    ]);

    if($res_id && !is_wp_error($res_id)){
        update_post_meta($res_id,'room_id',$room_id);
        update_post_meta($res_id,'client_name',$name);
        update_post_meta($res_id,'client_email',$email);
        update_post_meta($res_id,'client_phone',$phone);
        update_post_meta($res_id,'start_date',$start);
        update_post_meta($res_id,'end_date',$end);
        update_post_meta($res_id,'message',$message);
        update_post_meta($res_id,'status','pending');

        // Emails
        $admin_email = get_option('admin_email');
        wp_mail($admin_email, "Nouvelle réservation: Room #{$room_id}",
            "Nouvelle réservation par $name\nDates: $start → $end\nEmail: $email\nTéléphone: $phone");

        wp_mail($email, "Confirmation de réservation",
            "Bonjour $name,\nMerci pour votre réservation du $start au $end.");

        // Génération PDF
        br_generate_pdf_and_attach($res_id);

        wp_redirect(add_query_arg('br_success','1', wp_get_referer() ?: home_url()));
        exit;
    }

    wp_redirect(wp_get_referer() ?: home_url());
    exit;
}

// Vérification de chevauchement
function br_check_availability($room_id, $start, $end){
    $args = [
        'post_type'=>'br_reservation',
        'posts_per_page'=>-1,
        'meta_query'=>[
            ['key'=>'room_id','value'=>$room_id,'compare'=>'=']
        ]
    ];
    $q = new WP_Query($args);
    if($q->have_posts()){
        while($q->have_posts()){
            $q->the_post();
            $rs = get_post_meta(get_the_ID(),'start_date',true);
            $re = get_post_meta(get_the_ID(),'end_date',true);
            if(!$rs) continue;
            if(br_dates_overlap($start,$end,$rs,$re)){
                wp_reset_postdata();
                return true;
            }
        }
        wp_reset_postdata();
    }
    return false;
}

function br_dates_overlap($a_start,$a_end,$b_start,$b_end){
    $a_s=strtotime($a_start);
    $a_e=strtotime($a_end);
    $b_s=strtotime($b_start);
    $b_e=strtotime($b_end);
    return ($a_s <= $b_e) && ($b_s <= $a_e);
}
