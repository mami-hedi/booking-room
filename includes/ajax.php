<?php
if (!defined('ABSPATH')) exit;

add_action('wp_ajax_nopriv_br_fetch_reservations','br_fetch_reservations');
add_action('wp_ajax_br_fetch_reservations','br_fetch_reservations');

function br_fetch_reservations(){
    $room_id = intval($_POST['room_id'] ?? 0);
    if(!$room_id) wp_send_json([]);

    $args = [
        'post_type'=>'br_reservation',
        'posts_per_page'=>-1,
        'meta_query'=>[['key'=>'room_id','value'=>$room_id,'compare'=>'=']]
    ];
    $q = new WP_Query($args);
    $events=[];
    if($q->have_posts()){
        while($q->have_posts()){
            $q->the_post();
            $start = get_post_meta(get_the_ID(),'start_date',true);
            $end = get_post_meta(get_the_ID(),'end_date',true);
            if($start){
                $events[]= [
                    'title'=>'Réservé',
                    'start'=>$start,
                    'end'=>date('Y-m-d', strtotime($end . ' +1 day')),
                    'allDay'=>true
                ];
            }
        }
        wp_reset_postdata();
    }
    wp_send_json($events);
}
