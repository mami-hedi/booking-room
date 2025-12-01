<?php
if (!defined('ABSPATH')) exit;

add_action('init','br_handle_ical_export');

function br_handle_ical_export(){
    if(isset($_GET['br_action'], $_GET['room_id']) && $_GET['br_action']=='export_ical'){
        $room_id=intval($_GET['room_id']);
        if(!$room_id) wp_die('Invalid room');

        $args=['post_type'=>'br_reservation','posts_per_page'=>-1,'meta_query'=>[['key'=>'room_id','value'=>$room_id,'compare'=>'=']]];
        $q=new WP_Query($args);

        header('Content-Type:text/calendar; charset=utf-8');
        header('Content-Disposition:attachment; filename=room_'.$room_id.'_reservations.ics');

        echo "BEGIN:VCALENDAR\r\nVERSION:2.0\r\nPRODID:-//MH Digital Solution//BookingRoom//FR\r\n";

        if($q->have_posts()){
            while($q->have_posts()){
                $q->the_post();
                $uid=get_the_ID().'@'.$_SERVER['HTTP_HOST'];
                $start=get_post_meta(get_the_ID(),'start_date',true);
                $end=get_post_meta(get_the_ID(),'end_date',true);
                $summary='Réservé';
                $dtstart=str_replace('-','',$start).'T000000';
                $dtend=str_replace('-','',$end).'T000000';
                echo "BEGIN:VEVENT\r\nUID:{$uid}\r\nDTSTAMP:".gmdate('Ymd\THis\Z')."\r\nDTSTART:{$dtstart}\r\nDTEND:{$dtend}\r\nSUMMARY:{$summary}\r\nEND:VEVENT\r\n";
            }
            wp_reset_postdata();
        }
        echo "END:VCALENDAR";
        exit;
    }
}
