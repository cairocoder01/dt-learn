<?php
/**
 * Template for displaying lesson archives
 */
dt_please_log_in();

if ( ! current_user_can( 'access_disciple_tools' ) ) {
    wp_safe_redirect( '/registered' );
    exit();
}

wp_enqueue_style(
    'dt-learn',
    plugin_dir_url(__FILE__) . 'css/learn.css',
    [],
    filemtime(plugin_dir_path(__FILE__) . 'css/learn.css')
);

$taxonomy = get_taxonomy( 'course' );
$term = get_query_var( 'term' );
$term_object = get_term( $term, $taxonomy );
$post_type = get_post_type();
$dt_post_types = DT_Posts::get_post_types();
$is_dt_post_type = isset( $post_type ) && in_array( $post_type, $dt_post_types );
$post_type_object = isset( $post_type ) ? get_post_type_object( $post_type ) : null;
get_header();
?>

    <div id="primary" class="content-area">
        <main id="main" class="site-main">
            <?php if (have_posts()) : ?>
                <header class="page-header">
                    <h1 class="page-title"><?php _e('Lessons', 'dt-learn'); ?></h1>
                </header>

                <?php
                // Get all courses
                $courses = get_terms([
                    'taxonomy' => 'courses',
                    'hide_empty' => true,
                ]);

                // Display courses and their lessons
                foreach ($courses as $course) :
                    // Get lessons for this course
                    $lessons = new WP_Query([
                        'post_type' => 'lessons',
                        'posts_per_page' => -1,
                        'tax_query' => [
                            [
                                'taxonomy' => 'courses',
                                'field' => 'term_id',
                                'terms' => $course->term_id,
                            ],
                        ],
                        'orderby' => 'menu_order',
                        'order' => 'ASC',
                    ]);
                    ?>

                    <section class="course-section">
                        <h2 class="course-title"><?php echo esc_html($course->name); ?></h2>

                        <?php if ($lessons->have_posts()) : ?>
                            <ul class="lessons-list">
                                <?php while ($lessons->have_posts()) : $lessons->the_post(); ?>
                                    <li class="lesson-item">
                                        <a href="<?php the_permalink(); ?>">
                                            <?php the_title(); ?>
                                        </a>
                                        <?php if (has_excerpt()) : ?>
                                            <p class="lesson-excerpt"><?php echo get_the_excerpt(); ?></p>
                                        <?php endif; ?>
                                    </li>
                                <?php endwhile; ?>
                            </ul>
                        <?php endif; ?>
                        <?php wp_reset_postdata(); ?>
                    </section>

                <?php endforeach; ?>

            <?php else : ?>
                <p><?php _e('No lessons found.', 'dt-learn'); ?></p>
            <?php endif; ?>
        </main>
    </div>

<?php
get_footer();
