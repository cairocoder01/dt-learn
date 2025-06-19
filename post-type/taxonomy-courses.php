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

        add_filter( 'desktop_navbar_menu_options', [ $this, 'add_navigation_links' ], 50 );
        add_filter('template_include', [$this, 'load_template']);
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

    public function add_navigation_links( $tabs ) {
        $tabs['courses'] = [
            'link' => site_url( '/courses/' ),
            'label' => __( 'Learn', 'disciple_tools' )
        ];
        return $tabs;
    }
    public function rewrite_init(){
        add_rewrite_rule( 'courses$', 'index.php?taxonomy=course&post_type=lessons', 'top' );
    }

    public function add_post_type_to_course_query( $query ) {
        if ( ! is_admin() && $query->is_tax( 'courses' ) && $query->is_main_query() ) {
            $query->set( 'post_type', 'lessons' );
            $query->set( 'orderBy', 'menu_order' );
            $query->set( 'order', 'ASC' );
        }
    }

    public function load_template($template) {
        if (is_tax('courses')) {
            if (is_tax('courses') && !is_tax('courses', '')) {
                // Single course view (courses/{slug})
                $course_template = plugin_dir_path(__DIR__) . 'templates/taxonomy-courses-single.php';
                if (file_exists($course_template)) {
                    return $course_template;
                }
            } else {
                // Courses archive view (courses/)
                $courses_template = plugin_dir_path(__DIR__) . 'templates/taxonomy-courses.php';
                if (file_exists($courses_template)) {
                    return $courses_template;
                }
            }
        }
        return $template;
    }
}
