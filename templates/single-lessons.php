<?php
/**
 * Template for displaying single lessons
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
            <?php
            while (have_posts()) :
                the_post();
                ?>
                <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                    <header class="entry-header">
                        <h1 class="entry-title"><?php the_title(); ?></h1>
                    </header>

                    <div class="entry-content">
                        <?php
                        the_content();
                        ?>
                    </div>
                </article>
            <?php
            endwhile;
            ?>
        </main>
    </div>

<?php
get_footer();
