<?php
if ( !defined( 'ABSPATH' ) ) { exit; } // Exit if accessed directly.

class Disciple_Tools_Learn_Endpoints
{
    /**
     * @todo Set the permissions your endpoint needs
     * @link https://github.com/DiscipleTools/Documentation/blob/master/theme-core/capabilities.md
     * @var string[]
     */
    public $permissions = [ 'access_contacts' ];


    /**
     * @todo define the name of the $namespace
     * @todo define the name of the rest route
     * @todo defne method (CREATABLE, READABLE)
     * @todo apply permission strategy. '__return_true' essentially skips the permission check.
     */
    //See https://github.com/DiscipleTools/disciple-tools-theme/wiki/Site-to-Site-Link for outside of wordpress authentication
    public function add_api_routes() {
        $namespace = 'dt-learn/v1';

        register_rest_route(
            $namespace, '/lessons/(?P<id>\d+)/completion', [
                'methods'  => 'POST',
                'callback' => [ $this, 'toggle_lesson_completion' ],
                'permission_callback' => function( WP_REST_Request $request ) {
                    return $this->has_permission();
                },
                'args' => [
                    'id' => [
                        'required' => true,
                        'type' => 'integer',
                    ],
                ],
            ]
        );
    }

    public function toggle_lesson_completion(WP_REST_Request $request) {
        $user_id = get_current_user_id();
        $lesson_id = $request->get_param('id');

        $completed_lessons = get_user_meta($user_id, 'dt_completed_lessons', true);

        // Ensure we have a valid JSON array
        if (empty($completed_lessons)) {
            $completed_lessons = '[]';
        }

        // Decode the JSON string to array
        $completed_array = json_decode($completed_lessons, true);
        if (!is_array($completed_array)) {
            $completed_array = [];
        }

        // Toggle completion status
        if (in_array($lesson_id, $completed_array)) {
            $completed_array = array_values(array_diff($completed_array, [$lesson_id]));
            $status = 'incomplete';
        } else {
            $completed_array[] = $lesson_id;
            $status = 'complete';
        }

        // Store as JSON string
        update_user_meta($user_id, 'dt_completed_lessons', json_encode(array_values($completed_array)));


        return new WP_REST_Response([
            'status' => $status,
            'lesson_id' => $lesson_id
        ], 200);
    }


    private static $_instance = null;
    public static function instance() {
        if ( is_null( self::$_instance ) ) {
            self::$_instance = new self();
        }
        return self::$_instance;
    } // End instance()
    public function __construct() {
        add_action( 'rest_api_init', [ $this, 'add_api_routes' ] );
    }
    public function has_permission(){
        $pass = false;
        foreach ( $this->permissions as $permission ){
            if ( current_user_can( $permission ) ){
                $pass = true;
            }
        }
        return $pass;
    }
}
Disciple_Tools_Learn_Endpoints::instance();
