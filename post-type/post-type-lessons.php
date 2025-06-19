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
        add_action('restrict_manage_posts', [$this, 'add_course_filter']);
        add_action('parse_query', [$this, 'filter_lessons_by_course']);

        add_filter('template_include', [$this, 'load_template']);
    }

    /**
     * Registers the lessons custom post type
     *
     * @return void
     * @since 1.0.0
     */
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

    public function load_template($template) {
        global $post;

        if (is_singular('lessons')) {
            $single_template = plugin_dir_path(__DIR__) . 'templates/single-lessons.php';
            if (file_exists($single_template)) {
                return $single_template;
            }
        } else if (is_post_type_archive('lessons')) {
            $archive_template = plugin_dir_path(__DIR__) . 'templates/archive-lessons.php';
            if (file_exists($archive_template)) {
                return $archive_template;
            }

        }

        return $template;
    }
    /**
     * Adds a course filter dropdown to the lessons post type admin screen
     *
     * @return void
     * @since 1.0.0
     */
    public function add_course_filter()
    {
        global $typenow;
        if ($typenow == 'lessons') {
            $selected = isset($_GET['courses']) ? $_GET['courses'] : '';
            wp_dropdown_categories(array(
                'show_option_all' => __('All Courses', 'dt-learn'),
                'taxonomy' => 'courses',
                'name' => 'courses',
                'selected' => $selected,
                'hierarchical' => true,
                'depth' => 3,
                'show_count' => true,
                'hide_empty' => false,
            ));
        }
    }

    /**
     * Filters lessons by selected course in admin list view
     *
     * @param WP_Query $query The WordPress query object
     * @return void
     * @since 1.0.0
     */
    public function filter_lessons_by_course($query)
    {
        global $pagenow;
        $qv = &$query->query_vars;
        if ($pagenow == 'edit.php' && isset($qv['post_type']) && $qv['post_type'] == 'lessons' && isset($_GET['courses']) && $_GET['courses'] != '') {
            $qv['tax_query'] = array(array(
                'taxonomy' => 'courses',
                'field' => 'id',
                'terms' => array($_GET['courses'])
            ));
        }
    }
}
