<?php
if (!defined('ABSPATH')) {
    exit;
} // Exit if accessed directly.


class DT_Learn_Base
{
    public static $taxonomy = 'courses';
    public static $post_type = 'lessons';

    private static $_instance = null;
    public static function instance() {
        if ( is_null( self::$_instance ) ) {
            self::$_instance = new self();
        }
        return self::$_instance;
    }

    public function __construct()
    {
        add_filter('template_include', [$this, 'load_template']);
        add_filter( 'desktop_navbar_menu_options', [ $this, 'add_navigation_links' ], 50 );
    }

    /**
     * Load a template part from the plugin
     *
     * @param string $slug The slug name for the generic template
     * @param string $name The name of the specialized template
     * @param array  $args Optional. Additional arguments passed to the template
     * @return void
     */
    public static function get_template_part($slug, $name = null, $args = []) {
        $templates = [];
        $name = (string) $name;
        if ($name !== '') {
            $templates[] = "{$slug}-{$name}.php";
        }
        $templates[] = "{$slug}.php";

        // Extract variables if any were passed
        if (!empty($args) && is_array($args)) {
            extract($args);
        }

        // Look for template file in plugin
        $template = false;
        $template_path = plugin_dir_path(__DIR__) . 'templates/parts/';

        foreach ($templates as $template_name) {
            if (file_exists($template_path . $template_name)) {
                $template = $template_path . $template_name;
                break;
            }
        }

        if ($template) {
            include $template;
        }
    }

    public function load_template($template) {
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
        } else if (is_tax('courses')) {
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

    public function add_navigation_links( $tabs ) {
        $tabs['courses'] = [
            'link' => site_url( '/courses/' ),
            'label' => __( 'Learn', 'disciple_tools' )
        ];
        return $tabs;
    }
}
