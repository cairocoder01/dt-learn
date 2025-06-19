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
        add_action('init', [$this, 'rewrite_init']);
        add_action('parse_query', [$this, 'add_post_type_to_course_query']);

        add_filter('posts_join', [$this, 'add_completion_join'], 10, 2);
        add_filter('posts_fields', [$this, 'add_completion_field'], 10, 2);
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
            'rewrite' => [
                'slug' => 'courses',
                'hierarchical' => true,  // If the taxonomy is hierarchical, allow for hierarchical URLs
            ],
            'capabilities' => [
                'manage_terms' => 'manage_dt',
                'edit_terms' => 'manage_dt',
                'delete_terms' => 'manage_dt',
                'assign_terms' => 'manage_dt',
            ],
        ];

        register_taxonomy(DT_Learn_Base::$taxonomy, [DT_Learn_Base::$post_type], $args);
    }

    public function rewrite_init(){
        add_rewrite_rule( 'courses$', 'index.php?taxonomy=course&post_type=' . DT_Learn_Base::$post_type, 'top' );
    }

    public function add_post_type_to_course_query( $query ) {
        if ( ! is_admin() && $query->is_tax( DT_Learn_Base::$taxonomy ) && $query->is_main_query() ) {
            $query->set( 'post_type', DT_Learn_Base::$post_type );
            $query->set( 'orderBy', 'menu_order' );
            $query->set( 'order', 'ASC' );
        }
    }

    public function add_completion_join($join, $query) {
        if (!is_user_logged_in()) {
            return $join;
        }

        if ($query->get('post_type') !== DT_Learn_Base::$post_type) {
            return $join;
        }

        global $wpdb;
        $user_id = get_current_user_id();

        $join .= " LEFT JOIN {$wpdb->usermeta} um ON (um.meta_key = 'dt_completed_lessons' AND um.user_id = {$user_id})";

        return $join;
    }

    public function add_completion_field($fields, $query) {
        if (!is_user_logged_in()) {
            return $fields;
        }

        if ($query->get('post_type') !== DT_Learn_Base::$post_type) {
            return $fields;
        }

        // Using JSON_CONTAINS for better handling of the stored array
        $fields .= ", CASE
        WHEN um.meta_value IS NULL THEN 0
        WHEN um.meta_value = '' THEN 0
        WHEN JSON_CONTAINS(um.meta_value, CAST(wp_posts.ID AS JSON)) THEN 1
        ELSE 0
    END as is_completed";

        return $fields;
    }


    public function add_completion_field_to_select($fields, $query) {
        if (!is_user_logged_in()) {
            return $fields;
        }

        if ($query->get('post_type') !== DT_Learn_Base::$post_type) {
            return $fields;
        }

        global $wpdb;

        // Add FIND_IN_SET to check if post ID exists in the serialized array
        $fields .= ", IF(FIND_IN_SET({$wpdb->posts}.ID, REPLACE(REPLACE(um.meta_value, '[', ''), ']', '')), 1, 0) as is_completed";

        return $fields;
    }

}
