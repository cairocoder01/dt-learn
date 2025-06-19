<?php
$post = get_post();
$is_completed = isset($post->is_completed) ? (bool)$post->is_completed : false;
?>
<article class="bordered-box <?php echo $is_completed ? 'completed' : '' ?>" id="lesson-<?php the_ID(); ?>">
    <div class="section-header">
        <h2 class="entry-title"
            style="view-transition-name: lesson-<?php the_ID() ?>"
        ><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
        <?php if ($is_completed): ?>
            <span class="completion-status">
                <span class="mdi mdi-check-circle"></span>
            </span>
        <?php endif; ?>

    </div>

    <div class="section-body">
        <div class="entry-content"><?php the_excerpt(); ?></div>
    </div>

    <div class="section-meta">
        <ul class="entry-taxonomy"><?php the_terms( null, 'course', '<li>', '', '</li>' ) ?></ul>
    </div>
</article>
