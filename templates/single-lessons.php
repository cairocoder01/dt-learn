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
            </article><!-- .bordered-box -->
        </div><!-- .cell -->
    </div><!-- #content -->
</div><!-- .single-lessons -->

<?php get_footer(); ?>
