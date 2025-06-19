<?php
/**
 * Template for displaying courses archive
 */
wp_enqueue_style(
    'dt-learn',
    plugin_dir_url(__FILE__) . 'css/learn.css',
    [],
    filemtime(plugin_dir_path(__FILE__) . 'css/learn.css')
);

get_header();
?>

    <div id="primary" class="content-area">
        <main id="main" class="site-main">
            <header class="page-header">
                <h1 class="page-title"><?php _e('Available Courses', 'dt-learn'); ?></h1>
            </header>

            <div class="courses-grid">
                <?php
                $courses = get_terms([
                    'taxonomy' => 'courses',
                    'hide_empty' => true,
                ]);

                if (!empty($courses)) :
                    foreach ($courses as $course) :
                        // Count lessons in this course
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
                        ]);
                        ?>
                        <article class="course-card">
                            <h2 class="course-title">
                                <a href="<?php echo esc_url(get_term_link($course)); ?>">
                                    <?php echo esc_html($course->name); ?>
                                </a>
                            </h2>

                            <?php if (!empty($course->description)) : ?>
                                <div class="course-description">
                                    <?php echo wp_kses_post($course->description); ?>
                                </div>
                            <?php endif; ?>

                            <div class="course-meta">
                            <span class="lesson-count">
                                <?php
                                printf(
                                    _n('%s Lesson', '%s Lessons', $lessons->post_count, 'dt-learn'),
                                    number_format_i18n($lessons->post_count)
                                );
                                ?>
                            </span>
                            </div>
                        </article>
                    <?php
                    endforeach;
                else : ?>
                    <p><?php _e('No courses found.', 'dt-learn'); ?></p>
                <?php endif; ?>
            </div>
        </main>
    </div>

<?php
get_footer();
