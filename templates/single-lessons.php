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

$post_type = get_post_type();
$post = get_post();
$dt_post_types = DT_Posts::get_post_types();
$is_dt_post_type = isset( $post_type ) && in_array( $post_type, $dt_post_types );
$post_type_object = isset( $post_type ) ? get_post_type_object( $post_type ) : null;
$term = null;
$the_terms = get_the_terms( $post, 'courses' );
if ( isset( $the_terms ) && count( $the_terms ) > 0 ) {
    $term = $the_terms[0];
}
function show_breadcrumb( $name, $type ) {
    $list = '';
    $home = get_bloginfo( 'url' );
    if ( $type && $name ){
        $this_term = get_term_by( 'id', $name, $type );
        $parentID = $this_term->parent;
        while ( $parentID > 0 ){
            $parent = get_term_by( 'id', $parentID, $type );
            $url = get_term_link( $parentID, $type );
            $list = "<li><a href='".$url."'>".$parent->name.'</a></li>'.$list;
            $parentID = $parent->parent;
        }
        $url = get_term_link( $this_term->term_id, $type );
        $list = $list."<li><a href='$url'>".$this_term->name.'</a></li>';
    }

    if ( $list ) { echo "<ul class='breadcrumbs'>".$list.'</ul>';
    }
}

get_header();
?>

<div class="single-lessons" style="padding: 15px">
    <div id="content" role="main" class="grid-x grid-margin-x grid-margin-y">
        <aside id="course-nav" class="large-2 medium-3 small-12 cell ">
            <?php DT_Learn_Base::get_template_part( 'nav', 'courses' ); ?>
        </aside>
        <div class="large-10 medium-9 small-12 cell ">
            <article class="bordered-box" id="lesson-<?php the_ID(); ?>">
                <div class="section-header" style="display: block;">
                    <h1 class="entry-title"
                        style="view-transition-name: lesson-title-<?php the_ID() ?>"
                    ><?php the_title(); ?></h1>
                </div>
                <div class="section-subheader">
                    <?php if ( isset( $term ) ): ?>
                        <?php show_breadcrumb( $term->term_id, 'courses' ); ?>
                    <?php endif; ?>
                </div>
                <hr />

                <div class="section-body">
                    <?php the_content(); ?>
                </div>

                <?php if (is_user_logged_in()):
                    $dt_completed_lessons = get_user_meta(get_current_user_id(), 'dt_completed_lessons', true);
                    $completed_lessons = json_decode($dt_completed_lessons, true);
                    $is_completed = is_array($completed_lessons) && in_array(get_the_ID(), $completed_lessons);
                    ?>
                    <div class="lesson-completion">
                        <button
                            id="lesson-completion-btn"
                            class="button <?php echo $is_completed ? 'completed' : ''; ?>"
                            data-lesson-id="<?php echo get_the_ID(); ?>"
                            data-nonce="<?php echo wp_create_nonce('wp_rest'); ?>"
                            onclick="handleLessonCompletion(this)"
                        >
                            <?php if ($is_completed): ?>
                                <span class="dashicons dashicons-yes"></span> Completed
                            <?php else: ?>
                                Mark Complete
                            <?php endif; ?>
                        </button>
                    </div>
                <?php endif; ?>

            </article><!-- .bordered-box -->
        </div><!-- .cell -->
    </div><!-- #content -->
</div><!-- .single-lessons -->
<script>
    function handleLessonCompletion(btn) {
        const lessonId = btn.dataset.lessonId;
        const nonce = btn.dataset.nonce;

        fetch(`/wp-json/dt-learn/v1/lessons/${lessonId}/completion`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-WP-Nonce': nonce
            }
        })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'complete') {
                    btn.classList.add('completed');
                    btn.innerHTML = '<span class="dashicons dashicons-yes"></span> Completed';
                } else {
                    btn.classList.remove('completed');
                    btn.innerHTML = 'Mark Complete';
                }
            })
            .catch(error => console.error('Error:', error));
    }
</script>
<?php get_footer(); ?>
