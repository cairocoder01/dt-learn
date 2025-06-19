<?php
/** @var array $args */
$term_object = $args;
?>
<?php if ( isset( $term_object ) && isset( $term_object->name ) ): ?>
    <div class="bordered-box">
        <h1 class="entry-title"><?php echo $term_object->name ?></h1>
        <p><?php echo $term_object->description ?></p>
        <div class="section-meta">
            <h2>Courses</h2>
            <div class="course-list">
                <article class="bordered-box">
                    <div class="section-header">
                        <h2 class="entry-title">Child Course</h2>
                    </div>
                </article>
                <article class="bordered-box">
                    <div class="section-header">
                        <h2 class="entry-title">Child Course</h2>
                    </div>
                </article>
                <article class="bordered-box">
                    <div class="section-header">
                        <h2 class="entry-title">Child Course</h2>
                    </div>
                </article>
            </div>
        </div>
    </div>
<?php endif; ?>
