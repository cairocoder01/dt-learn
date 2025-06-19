<?php
if ( !defined( 'ABSPATH' ) ) { exit; } // Exit if accessed directly.

require_once 'base.php';
DT_Learn_Base::instance();

require_once 'post-type-lessons.php';
require_once 'taxonomy-courses.php';
DT_Learn_Lessons::instance();
DT_Learn_Courses::instance();

/**
 * @todo require_once and load additional modules
 */
