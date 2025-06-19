<?php
/**
 * Page displayed for individual course taxonomy term.
 * URL: /courses/{term-slug}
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

$tax = get_query_var( 'taxonomy' );
$taxonomy = get_taxonomy( $tax );
$term = get_query_var( 'term' );
$term_object = get_term_by( 'slug', $term, $tax);
$post_type = get_post_type();
$dt_post_types = DT_Posts::get_post_types();
$is_dt_post_type = isset( $post_type ) && in_array( $post_type, $dt_post_types );
$post_type_object = isset( $post_type ) ? get_post_type_object( $post_type ) : null;
get_header();
?>
<div class="taxonomy-course">
    <div id="content" role="main" class="grid-x grid-margin-x grid-margin-y">
        <aside id="course-nav" class="large-2 medium-3 small-12 cell bordered-box">
            <?php DT_Learn_Base::get_template_part( 'nav', 'courses' ); ?>
        </aside>

        <main class="site-main large-10 medium-9 small-12 cell ">
            <div style="display:none;">
                <pre><code>pagename:<?php print_r( get_query_var( 'pagename' ) ); ?></code></pre>
                <pre><code>page:<?php print_r( get_query_var( 'page' ) ); ?></code></pre>
                <pre><code>taxonomy:<?php print_r( $tax ); ?></code></pre>
                <pre><code>term:<?php print_r( get_query_var( 'term' ) ); ?></code></pre>
                <pre><code>p:<?php print_r( get_query_var( 'p' ) ); ?></code></pre>
                <pre><code>post_type:<?php print_r( get_query_var( 'post_type' ) ); ?></code></pre>
                <pre><code>post:<?php /*print_r( $post_type_object );*/ ?></code></pre>
                <pre><code>taxonomy:<?php print_r( $taxonomy ); ?></code></pre>
                <pre><code>term_object:<?php print_r( $term_object ); ?></code></pre>
            </div>

            <?php DT_Learn_Base::get_template_part( 'tile', 'course-overview', $term_object ); ?>

            <h2><?php esc_html_e( 'Lessons', 'disciple_tools' ) ?></h2>
            <div class="lesson-list">
                <?php if ( have_posts() ) : ?>
                    <?php while ( have_posts() ) : the_post(); ?>
                        <?php DT_Learn_Base::get_template_part( 'tile', 'lesson' ); ?>
                    <?php endwhile; ?>
                    <?php the_posts_navigation(); ?>
                <?php else : ?>
                    <p><?php esc_html_e( 'No lessons found matching this course.', 'disciple_tools' ); ?></p>
                <?php endif; ?>
            </div>
        </main>
    </div>
</div>

<?php get_footer(); ?>
