<?php

$taxonomy_name = DT_Learn_Base::$taxonomy;
$dt_completed_lessons = is_user_logged_in() ? get_user_meta(get_current_user_id(), 'dt_completed_lessons', true) : [];
$completed_lessons = [];
if ( !empty( $dt_completed_lessons ) ) {
    $completed_lessons = json_decode($dt_completed_lessons, true);
}
// get lessons and group by their term_id
$posts_query = new WP_Query(array(
    'numberposts'       => 200,
    'posts_per_page'   => 200,
    'orderby'          => 'menu_order',
    'order'            => 'ASC',
    'post_type'        => DT_Learn_Base::$post_type,
    'post_status'      => 'publish',
));
$lessons = [];
if ( $posts_query->have_posts() ) :
    while ( $posts_query->have_posts() ) : $posts_query->the_post();
        $post_id = get_the_ID();

        // Get the terms for a specific taxonomy
        $taxonomy_name = DT_Learn_Base::$taxonomy;
        $terms = get_the_terms( $post_id, $taxonomy_name );

        if ( $terms && ! is_wp_error( $terms ) ) {
            foreach ($terms as $term) {
                if (!isset($lessons[$term->term_id])) {
                    $lessons[$term->term_id] = [];
                }
                $is_completed = is_array($completed_lessons) && in_array($post_id, $completed_lessons);

                $lessons[$term->term_id][] = [
                    'post_id' => $post_id,
                    'title' => get_the_title(),
                    'url' => get_the_permalink(),
                    'completed' => $is_completed,
                ];
            }
        }
    endwhile;
    wp_reset_postdata();
endif;

// get all terms in course taxonomy
$terms = get_terms(
    array(
        'taxonomy'   => $taxonomy_name,
        'hide_empty' => false, // Set to true if you don't want to show terms with no posts
        'orderby'    => 'name', // Or 'slug', 'term_id', etc.
        'order'      => 'ASC',
    //        'parent'     => 0,      // Get only top-level terms initially
    )
);


// build nested course hierarchy only if terms were retrieved successfully
$course_hierarchy = [];
if (!is_wp_error($terms)) {
    $course_hierarchy = get_child_courses($terms, $lessons);
}

function get_child_courses( $all_courses, $lessons, $parent_id = 0 ) {
    $parent_course = [
        'open' => false,
        'children' => [],
    ];

    foreach ( $all_courses as $course ) {
        if ( $course->parent == $parent_id ) {
            $child_course = get_child_courses( $all_courses, $lessons, $course->term_id );
            $child_lessons = array_key_exists( $course->term_id, $lessons ) ? $lessons[$course->term_id] : [];

            $is_active_course = $course->slug === get_query_var( 'course' );
            $has_active_lesson = in_array( get_query_var( 'p' ), array_column( $child_lessons, 'post_id' ) );

            $parent_course['children'][$course->term_id] = [
                'term_id' => $course->term_id,
                'name' => $course->name,
                'slug' => $course->slug,
                'open' => $child_course['open'] || $is_active_course || $has_active_lesson,
                'children' => $child_course['children'],
                'lessons' => $child_lessons,
            ];
            if ( $parent_course['children'][$course->term_id]['open'] ) {
                $parent_course['open'] = true;
            }
        }
    }

    return $parent_course;
}

if ( !empty( $course_hierarchy ) && !empty( $course_hierarchy['children'] ) ) {
    // if there's only one root level element, open it by default
    if ( count( $course_hierarchy['children'] ) === 1 ) {
        $keys = array_keys( $course_hierarchy['children'] );
        $course_hierarchy['children'][$keys[0]]['open'] = true;
    }

    // print out each course
    echo '<ul>';
    foreach ( $course_hierarchy['children'] as $course ) {
        display_hierarchical_term( $course, $taxonomy_name, $lessons );
    }
    echo '</ul>';
} else {
    echo '<p>No terms found in the ' . esc_html( $taxonomy_name ) . ' taxonomy.</p>';
}

/**
 * Recursively displays a taxonomy term and its children in a hierarchical list.
 *
 * @param WP_Term $term          The current term object.
 * @param string  $taxonomy_name The name of the taxonomy.
 */
function display_hierarchical_term( $term, $taxonomy_name, $lessons ) {
    $term_link = esc_url( get_term_link( $term['term_id'], $taxonomy_name ) );
    echo '<li class="'. ( $term['open'] ? 'active' : '' ) . '">';

    echo '<details'. ( $term['open'] ? ' open' : '' ) . '><summary>' . esc_html( $term['name'] ) . '</summary>';
    if ( !empty( $term['children'] ) ) {
        echo '<ul class="course-list">';
        echo '<li class="course-link"><a href="' . $term_link . '">' . __( 'All Lessons', 'disciple_tools' ) . '</a></li>';
        foreach ( $term['children'] as $child ) {
            display_hierarchical_term( $child, $taxonomy_name, $lessons );
        }
        echo '</ul>';
    } else if ( isset( $term['lessons'] ) ) {
        echo '<ul class="lessons">';
        echo '<li class="course-link"><a href="' . $term_link . '">' . __( 'All Lessons', 'disciple_tools' ) . '</a></li>';
        foreach ( $term['lessons'] as $lesson ) {
            $lesson_class = [];
            if ($lesson['post_id'] === get_query_var( 'p' )) {
                $lesson_class[] = 'active';
            }
            if ($lesson['completed'] === true) {
                $lesson_class[] = 'completed';
            }
            $class_attr = !empty($lesson_class) ? ' class="' . implode(' ', $lesson_class) . '"' : '';

            echo '<li' . $class_attr . '>' .
                '<a href="' . esc_url( $lesson['url'] ) . '">' . esc_html( $lesson['title'] ) .
                ($lesson['completed'] ? ' <span class="mdi mdi-check-circle"></span>' : '') .
                '</a></li>';
        }
        echo '</ul>';
    }
    echo '</details>';
    echo '</li>';
}
