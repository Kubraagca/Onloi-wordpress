<?php
/**
 * Plugin Name: Emergency User Creation Lock
 * Description: Temporarily blocks user creation, role promotion, REST user endpoints, and Application Passwords during incident response.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Permit only the B2B approval flow to provision a partner in LocalWP.
 * REST user endpoints and application passwords remain locked.
 */
function onloi_b2b_user_provisioning_exception(): bool {
	$user = wp_get_current_user();
	return function_exists( 'wp_get_environment_type' )
		&& 'local' === wp_get_environment_type()
		&& ! empty( $GLOBALS['onloi_b2b_user_provisioning'] )
		&& $user instanceof WP_User
		&& $user->exists()
		&& ! empty( $user->allcaps['manage_b2b_portal'] );
}

add_filter( 'pre_option_users_can_register', '__return_zero' );
add_filter( 'wp_is_application_passwords_available', '__return_false' );

add_filter(
	'map_meta_cap',
	function ( $caps, $cap, $user_id, $args ) {
		if ( onloi_b2b_user_provisioning_exception() ) {
			return $caps;
		}
		if ( in_array( $cap, array( 'create_users', 'promote_users' ), true ) ) {
			return array( 'do_not_allow' );
		}

		return $caps;
	},
	999,
	4
);

add_filter(
	'rest_pre_dispatch',
	function ( $result, $server, $request ) {
		$route = $request->get_route();

		if ( 0 === strpos( $route, '/wp/v2/users' ) ) {
			return new WP_Error(
				'rest_users_locked',
				'User endpoints are temporarily disabled.',
				array( 'status' => 403 )
			);
		}

		return $result;
	},
	10,
	3
);

add_filter(
	'wp_pre_insert_user_data',
	function ( $data, $update, $user_id, $userdata ) {
		if ( ! $update && onloi_b2b_user_provisioning_exception() ) {
			return $data;
		}
		if ( ! $update ) {
			wp_die(
				'User creation is temporarily disabled.',
				'User Creation Locked',
				array( 'response' => 403 )
			);
		}

		return $data;
	},
	999,
	4
);
