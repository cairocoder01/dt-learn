<article class="bordered-box" id="lesson-<?php the_ID(); ?>">
    <div class="section-header">
        <h2 class="entry-title"
            style="view-transition-name: lesson-<?php the_ID() ?>"
        ><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
    </div>

    <div class="section-body">
        <div class="entry-content"><?php the_excerpt(); ?></div>
    </div>

    <div class="section-meta">
        <ul class="entry-taxonomy"><?php the_terms( null, 'course', '<li>', '', '</li>' ) ?></ul>
    </div>
</article>
