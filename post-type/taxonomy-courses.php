<?php
if (!defined('ABSPATH')) {
    exit;
} // Exit if accessed directly.

/**
 * Class DT_Learn_Courses
 * Registers the courses taxonomy for the Disciple.Tools Learn system
 */
class DT_Learn_Courses
{
    private static $_instance = null;
    public static function instance() {
        if ( is_null( self::$_instance ) ) {
            self::$_instance = new self();
        }
        return self::$_instance;
    }

    public function __construct()
    {
        add_action('init', [$this, 'register_taxonomy']);
    }

    public function register_taxonomy()
    {
        $labels = array(
            'name' => __('Courses', 'dt-learn'),
            'singular_name' => __('Course', 'dt-learn'),
            'search_items' => __('Search Courses', 'dt-learn'),
            'all_items' => __('All Courses', 'dt-learn'),
            'parent_item' => __('Parent Course', 'dt-learn'),
            'parent_item_colon' => __('Parent Course:', 'dt-learn'),
            'edit_item' => __('Edit Course', 'dt-learn'),
            'update_item' => __('Update Course', 'dt-learn'),
            'add_new_item' => __('Add New Course', 'dt-learn'),
            'new_item_name' => __('New Course Name', 'dt-learn'),
            'menu_name' => __('Courses', 'dt-learn'),
        );

        $args = [
            'hierarchical' => true,
            'labels' => $labels,
            'show_ui' => true,
            'show_admin_column' => true,
            'query_var' => true,
            'rewrite' => ['slug' => 'courses'],
            'capabilities' => [
                'manage_terms' => 'manage_dt',
                'edit_terms' => 'manage_dt',
                'delete_terms' => 'manage_dt',
                'assign_terms' => 'manage_dt',
            ],
        ];

        register_taxonomy('courses', ['lessons'], $args);
    }
}
