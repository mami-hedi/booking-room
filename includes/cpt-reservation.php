<?php
if (!defined('ABSPATH')) exit;

/**
 * CPT : Réservation
 */
function br_register_cpt_reservation() {

    $labels = [
        'name'               => 'Réservations',
        'singular_name'      => 'Réservation',
        'menu_name'          => 'Réservations',
        'all_items'          => 'Toutes les réservations',
        'add_new'            => 'Ajouter une réservation',
        'add_new_item'       => 'Ajouter une nouvelle réservation',
        'edit_item'          => 'Modifier la réservation',
        'new_item'           => 'Nouvelle réservation',
        'view_item'          => 'Voir la réservation',
        'search_items'       => 'Rechercher une réservation',
        'not_found'          => 'Aucune réservation trouvée',
        'not_found_in_trash' => 'Aucune réservation dans la corbeille'
    ];

    $args = [
        'labels'             => $labels,
        'public'             => false, // pas visible publiquement
        'show_ui'            => true,  // visible dans l’admin
        'menu_icon'          => 'dashicons-calendar-alt',
        'supports'           => ['title', 'custom-fields'],
        'capability_type'    => 'post',
        'has_archive'        => false,
        'show_in_rest'       => true,
    ];

    register_post_type('br_reservation', $args);
}
add_action('init', 'br_register_cpt_reservation');

