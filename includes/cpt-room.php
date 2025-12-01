<?php
if (!defined('ABSPATH')) exit;

/**
 * CPT : Chambre
 */
function br_register_cpt_room() {

    $labels = [
        'name'               => 'Chambres',
        'singular_name'      => 'Chambre',
        'menu_name'          => 'Chambres',
        'all_items'          => 'Toutes les chambres',
        'add_new'            => 'Ajouter une chambre',
        'add_new_item'       => 'Ajouter une nouvelle chambre',
        'edit_item'          => 'Modifier la chambre',
        'new_item'           => 'Nouvelle chambre',
        'view_item'          => 'Voir la chambre',
        'search_items'       => 'Rechercher une chambre',
        'not_found'          => 'Aucune chambre trouvée',
        'not_found_in_trash' => 'Aucune chambre dans la corbeille'
    ];

    $args = [
        'labels'             => $labels,
        'public'             => true,
        'has_archive'        => true,
        'menu_icon'          => 'dashicons-admin-home',
        'supports'           => ['title', 'editor', 'thumbnail'],
        'rewrite'            => ['slug' => 'chambre'],
        'show_in_rest'       => true,
    ];

    register_post_type('br_room', $args);
}
add_action('init', 'br_register_cpt_room');

