<?php
if ( !defined( 'ABSPATH' ) ) { exit; } // Exit if accessed directly.

/**
 * Class Disciple_Tools_Learn_Base
 * Load the core post type hooks into the Disciple.Tools system
 */
class DT_Learn_Lessons {
    private static $_instance = null;
    public static function instance() {
        if ( is_null( self::$_instance ) ) {
            self::$_instance = new self();
        }
        return self::$_instance;
    }

    public function __construct() {
        add_action( 'init', [ $this, 'register_post_type' ] );
    }

    public function register_post_type() {
        $labels = array(
            'name' => __('Lessons', 'dt-learn'),
            'singular_name' => __('Lesson', 'dt-learn'),
            'menu_name' => __('Lessons', 'dt-learn'),
            'add_new' => __('Add New', 'dt-learn'),
            'add_new_item' => __('Add New Lesson', 'dt-learn'),
            'edit_item' => __('Edit Lesson', 'dt-learn'),
            'new_item' => __('New Lesson', 'dt-learn'),
            'view_item' => __('View Lesson', 'dt-learn'),
            'search_items' => __('Search Lessons', 'dt-learn'),
            'not_found' => __('No lessons found', 'dt-learn'),
            'not_found_in_trash' => __('No lessons found in trash', 'dt-learn')
        );

        $args = array(
            'labels' => $labels,
            'public' => true,
            'publicly_queryable' => true,
            'exclude_from_search' => true,
            'show_ui' => true,
            'show_in_menu' => true,
            'query_var' => true,
            'menu_position' => 50,
            'menu_icon' => 'dashicons-welcome-learn-more',
            'show_admin_column' => true,
            'rewrite' => [
                'slug' => 'lessons',
                'with_front' => true,
            ],
            'has_archive' => true, /* you can rename the slug here */
            'capability_type' => 'post',
            'capabilities' => array(
                'edit_post' => 'manage_dt',
                'read_post' => 'manage_dt',
                'delete_post' => 'manage_dt',
                'edit_posts' => 'manage_dt',
                'edit_others_posts' => 'manage_dt',
                'publish_posts' => 'manage_dt',
                'read_private_posts' => 'manage_dt'
            ),
            'hierarchical' => true,
            'supports' => [
                'title',
                'editor',
                'revisions',
                'thumbnail',
                'excerpt',
                'thumbnail',
                'post-formats',
            ],
            'taxonomies' => ['courses']
        );

        $args = apply_filters( 'site_link_system_post_type_args', $args );
        register_post_type('lessons', $args);
    }
}
