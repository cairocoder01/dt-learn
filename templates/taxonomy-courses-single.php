<?php
/**
 * Template for displaying single course
 */
wp_enqueue_style(
    'dt-learn',
    plugin_dir_url(__FILE__) . 'css/learn.css',
    [],
    filemtime(plugin_dir_path(__FILE__) . 'css/learn.css')
);

get_header();

$current_course = get_queried_object();
?>

    <div id="primary" class="content-area">
        <main id="main" class="site-main">
            <header class="page-header">
                <h1 class="page-title"><?php echo esc_html($current_course->name); ?></h1>
                <?php if (!empty($current_course->description)) : ?>
                    <div class="course-description">
                        <?php echo wp_kses_post($current_course->description); ?>
                    </div>
                <?php endif; ?>
            </header>

            <div class="lessons-list">
                <?php
                $lessons = new WP_Query([
                    'post_type' => 'lessons',
                    'posts_per_page' => -1,
                    'orderby' => 'menu_order',
                    'order' => 'ASC',
                    'tax_query' => [
                        [
                            'taxonomy' => 'courses',
                            'field' => 'term_id',
                            'terms' => $current_course->term_id,
                        ],
                    ],
                ]);

                if ($lessons->have_posts()) :
                    while ($lessons->have_posts()) : $lessons->the_post();
                        ?>
                        <article class="lesson-item">
                            <h2 class="lesson-title">
                                <a href="<?php the_permalink(); ?>">
                                    <?php the_title(); ?>
                                </a>
                            </h2>

                            <?php if (has_excerpt()) : ?>
                                <div class="lesson-excerpt">
                                    <?php the_excerpt(); ?>
                                </div>
                            <?php endif; ?>
                        </article>
                    <?php
                    endwhile;
                    wp_reset_postdata();
                else : ?>
                    <p><?php _e('No lessons found in this course.', 'dt-learn'); ?></p>
                <?php endif; ?>
            </div>
        </main>
    </div>

<?php
get_footer();
