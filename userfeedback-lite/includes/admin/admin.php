<?php
/**
 * Admin class.
 *
 * @since 1.0.0
 *
 * @package UserFeedback
 * @subpackage Admin
 * @author  David Paternina
 */

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register menu items for UserFeedback.
 *
 * @since 1.0.0
 * @access public
 *
 * @return void
 */
function userfeedback_admin_menu() {

	$menu_slug = 'userfeedback_surveys';
	$new_indicator = '<span class="userfeedback-menu-new-indicator">&nbsp;' . __( 'NEW!', 'userfeedback-lite' ) . '</span>';

	// Add main Menu Item
	add_menu_page(
		__( 'UserFeedback', 'userfeedback-lite' ),
		__( 'UserFeedback', 'userfeedback-lite' ) . UserFeedback()->notifications->get_count_for_admin_sidebar(),
		'userfeedback_create_edit_surveys',
		$menu_slug,
		'userfeedback_surveys_page',
		USERFEEDBACK_PLUGIN_URL . 'assets/img/logo-outline.svg',
		'100'
	);

	// Surveys
	add_submenu_page(
		$menu_slug,
		__( 'Surveys', 'userfeedback-lite' ),
		__( 'Surveys', 'userfeedback-lite' ),
		'userfeedback_create_edit_surveys',
		'userfeedback_surveys',
		'userfeedback_surveys_page'
	);

	// Results
	add_submenu_page(
		$menu_slug,
		__( 'Results', 'userfeedback-lite' ),
		__( 'Results', 'userfeedback-lite' ),
		'userfeedback_view_results',
		'userfeedback_results',
		'userfeedback_results_page'
	);
	
	// Post Ratings
	add_submenu_page(
		$menu_slug,
		__( 'Post Ratings', 'userfeedback-lite' ),
		__( 'Post Ratings', 'userfeedback-lite' ) . $new_indicator,
		'manage_options',
		'userfeedback_post_ratings',
		'userfeedback_post_ratings_page'
	);

	// Email Surveys
	add_submenu_page(
		$menu_slug,
		__( 'Email Surveys', 'userfeedback-lite' ),
		__( 'Email Surveys', 'userfeedback-lite' ) . $new_indicator,
		'manage_options',
		'userfeedback_email_surveys',
		'userfeedback_email_surveys_page'
	);

	//  Heatmaps
	add_submenu_page(
		$menu_slug,
		__( 'Heatmaps', 'userfeedback-lite' ),
		__( 'Heatmaps', 'userfeedback-lite' ) . $new_indicator,
		'manage_options',
		'userfeedback_heatmaps',
		'userfeedback_heatmaps_page'
	);

	$settings_menu_slug = 'userfeedback_settings';

	// Settings
	add_submenu_page(
		$menu_slug,
		__( 'Settings', 'userfeedback-lite' ),
		__( 'Settings', 'userfeedback-lite' ),
		'userfeedback_save_settings',
		$settings_menu_slug,
		'userfeedback_settings_page'
	);

	// Addons
	add_submenu_page(
		$menu_slug,
		__( 'Addons', 'userfeedback-lite' ),
		'<b style="color: ' . userfeedback_menu_highlight_color() . '">' . __( 'Addons', 'userfeedback-lite' ) . '</b>',
		'userfeedback_save_settings',
		'userfeedback_addons',
		'userfeedback_addons_page'
	);

	$settings_submenu_base = add_query_arg( 'page', $settings_menu_slug, admin_url( 'admin.php' ) );

	//  Integrations
	add_submenu_page(
		$menu_slug,
		__( 'Integrations', 'userfeedback-lite' ),
		'<span>' . __( 'Integrations', 'userfeedback-lite' ) . '</span>',
		'manage_options',
		$settings_submenu_base . '#/integrations'
	);

	// SMTP
	add_submenu_page(
		$menu_slug,
		__( 'SMTP', 'userfeedback-lite' ),
		__( 'SMTP', 'userfeedback-lite' ),
		'manage_options',
		'userfeedback_smtp',
		'userfeedback_smtp_page'
	);

	// About Us
	add_submenu_page(
		$menu_slug,
		__( 'About Us', 'userfeedback-lite' ),
		__( 'About Us', 'userfeedback-lite' ),
		'manage_options',
		$settings_submenu_base . '#/about'
	);

	// Growth Tools
	add_submenu_page(
		$menu_slug,
		__( 'Growth Tools', 'userfeedback-lite' ),
		__( 'Growth Tools', 'userfeedback-lite' ),
		'manage_options',
		$settings_submenu_base . '#/growth-tools'
	);

	// Suggest a Feature
	add_submenu_page(
		$menu_slug,
		__( 'Suggest a Feature', 'userfeedback-lite' ),
		'<span id="suggest_feature_menu">' . __( 'Suggest a Feature', 'userfeedback-lite' ) . '</span>',
		'manage_options',
		userfeedback_get_url( 'admin-menu', '', 'https://www.userfeedback.com/suggest-feature/' )
	);

	if ( ! userfeedback_is_pro_version() ) {
		add_submenu_page(
			$menu_slug,
			__( 'Upgrade to Pro:', 'userfeedback-lite' ),
			'<span class="userfeedback-upgrade-submenu"> ' . __( 'Upgrade to Pro', 'userfeedback-lite' ) . '</span>',
			'userfeedback_save_settings',
			userfeedback_get_upgrade_link( 'admin-menu', 'submenu', 'https://www.userfeedback.com/lite/' )
		);
	}

}

/**
 * Register admin bar menu items for UserFeedback.
 *
 * @since 1.3.0
 *
 * @param $admin_bar
 * @return void
 */
function userfeedback_admin_bar_menu( $admin_bar ) {
	$admin_bar->add_node([
		'id' => 'userfeedback-admin-bar',
		'title' => __( 'UserFeedback', 'userfeedback-lite' )
	]);

	$admin_bar->add_node([
		'id'    => 'userfeedback-admin-bar-all-surveys',
		'title' => __( 'All Surveys', 'userfeedback-lite' ),
		'parent' => 'userfeedback-admin-bar',
		'href'  => site_url( '/wp-admin/admin.php?page=userfeedback_surveys#/' )
	]);

	$admin_bar->add_node([
		'id'    => 'userfeedback-admin-bar-responses',
		'title' => __( 'Responses', 'userfeedback-lite' ),
		'parent'=> 'userfeedback-admin-bar',
		'href'  => site_url( '/wp-admin/admin.php?page=userfeedback_results#/' )
	]);

	$admin_bar->add_node([
		'id'     => 'userfeedback-admin-bar-help',
		'title'  => __( 'Help', 'userfeedback-lite' ),
		'parent' => 'userfeedback-admin-bar',
		'href'   => userfeedback_get_url( 'admin-menu', 'admin-bar', 'https://www.userfeedback.com/docs/' ),
		'meta'   => [
			'target' => '_blank'
		]
	]);

	if ( ! userfeedback_is_pro_version() ) {
		$admin_bar->add_node([
			'id'     => 'userfeedback-admin-bar-upgrade-pro',
			'title'  => __( 'Upgrade to Pro', 'userfeedback-lite' ),
			'parent' => 'userfeedback-admin-bar',
			'href'   => userfeedback_get_upgrade_link( 'admin-menu', 'admin-bar', 'https://www.userfeedback.com/lite/' ),
			'meta'   => [
				'target' => '_blank'
			]
		]);
	}
}

if ( is_admin() ) {
	add_action( 'admin_menu', 'userfeedback_admin_menu' );
	add_action('admin_bar_menu', 'userfeedback_admin_bar_menu', 100);
}

// ----------------------------------------------------
// ------------ Menu Callback functions ---------------
// ----------------------------------------------------

/**
 * Render UserFeedback Surveys page
 *
 * @return void
 */
function userfeedback_surveys_page() {
	echo '<div id="userfeedback-surveys"></div>';
}

/**
 * Render UserFeedback Results page
 *
 * @return void
 */
function userfeedback_results_page() {
	echo '<div id="userfeedback-results"></div>';
}

/**
 * Render UserFeedback Post Ratings page
 *
 * @return void
 */
function userfeedback_post_ratings_page() {
	echo '<div id="userfeedback-post-ratings"></div>';
}

/**
 * Render UserFeedback Email Surveys page
 *
 * @return void
 */
function userfeedback_email_surveys_page() {
	echo '<div id="userfeedback-email-surveys"></div>';
}

/**
 * Render UserFeedback Heatmap page
 *
 * @return void
 */
function userfeedback_heatmaps_page() {
	echo '<div id="userfeedback-heatmap"></div>';
}

/**
 * Render UserFeedback Settings page
 *
 * @return void
 */
function userfeedback_settings_page() {
	echo '<div id="userfeedback-settings"></div>';
}

/**
 * Render UserFeedback Addons page
 *
 * @return void
 */
function userfeedback_addons_page() {
	echo '<div id="userfeedback-addons"></div>';
}

/**
 * Render UserFeedback SMTP page
 *
 * @return void
 */
function userfeedback_smtp_page() {
	echo '<div id="userfeedback-smtp"></div>';
}

// ----------------------------------------------------
// ---------------- Additional hooks ------------------
// ----------------------------------------------------

function userfeedback_hide_admin_notices() {
	if ( userfeedback_screen_is_userfeedback() ) {
		remove_all_actions( 'admin_notices' );
	}
}
add_action( 'admin_head', 'userfeedback_hide_admin_notices', 1 );

/**
 * Messages asking the admin to update addons that are too old for core.
 *
 * See userfeedback_get_addon_min_versions().
 *
 * @return string[] Escaped HTML, keyed by addon slug.
 */
function userfeedback_get_outdated_addon_messages() {
	if ( ! current_user_can( 'update_plugins' ) ) {
		return array();
	}

	$messages = array();

	foreach ( userfeedback_get_outdated_addons() as $slug => $addon ) {
		$messages[ $slug ] = sprintf(
			// translators: %1$s is the addon name, %2$s is the version core needs, %3$s is the installed version.
			esc_html__( 'Please update the UserFeedback %1$s addon to version %2$s or newer. You have version %3$s.', 'userfeedback-lite' ),
			'<strong>' . esc_html( $addon['name'] ) . '</strong>',
			esc_html( $addon['version'] ),
			esc_html( $addon['installed_version'] )
		) . ' ' . esc_html( $addon['impact'] );
	}

	return $messages;
}

/**
 * Show the outdated-addon notice on admin screens outside UserFeedback.
 *
 * UserFeedback's own screens remove admin_notices, so they get the same message
 * through userfeedback_outdated_addons_vue_wp_notices() instead.
 *
 * @return void
 */
function userfeedback_outdated_addons_admin_notice() {
	foreach ( userfeedback_get_outdated_addon_messages() as $message ) {
		printf(
			'<div class="notice notice-warning"><p>%1$s <a href="%2$s">%3$s</a></p></div>',
			$message, // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in userfeedback_get_outdated_addon_messages().
			esc_url( self_admin_url( 'plugins.php' ) ),
			esc_html__( 'Go to Plugins', 'userfeedback-lite' )
		);
	}
}
add_action( 'admin_notices', 'userfeedback_outdated_addons_admin_notice' );
add_action( 'network_admin_notices', 'userfeedback_outdated_addons_admin_notice' );

/**
 * Show the outdated-addon notice on UserFeedback's own screens.
 *
 * Not dismissible: it goes away once the addon is updated.
 *
 * @param array $notices Notices for the Vue app.
 *
 * @return array
 */
function userfeedback_outdated_addons_vue_wp_notices( $notices ) {
	foreach ( userfeedback_get_outdated_addon_messages() as $slug => $message ) {
		$notices[] = array(
			'id'          => 'outdated-addon-' . $slug,
			'content'     => sprintf(
				'<p>%1$s</p><p><a href="%2$s" class="button user-feedback-button">%3$s</a></p>',
				$message,
				esc_url( self_admin_url( 'plugins.php' ) ),
				esc_html__( 'Go to Plugins', 'userfeedback-lite' )
			),
			'dismissable' => false,
			'type'        => 'warning',
		);
	}

	return $notices;
}
// After Lite's own filter, which starts from an empty list.
add_filter( 'userfeedback_vue_wp_notices', 'userfeedback_outdated_addons_vue_wp_notices', 20 );

/**
 * Add a link to the settings page to the plugins list
 *
 * @param array $links array of links for the plugins, adapted when the current plugin is found.
 *
 * @return array $links
 */
function userfeedback_add_action_links( $links ) {

	$docs = '<a title="' . esc_attr__( 'UserFeedback Knowledge Base', 'userfeedback-lite' ) . '" target="_blank" rel="noopener" href="' . userfeedback_get_url( 'all-plugins', 'kb-link', 'https://www.userfeedback.com/docs/' ) . '">' . esc_html__( 'Documentation', 'userfeedback-lite' ) . '</a>';
	array_unshift( $links, $docs );

	// If Lite, support goes to forum. If pro, it goes to our website
	if ( userfeedback_is_pro_version() ) {
		$support = '<a title="UserFeedback Pro Support" target="_blank" rel="noopener" href="' . userfeedback_get_url( 'all-plugins', 'pro-support-link', 'https://www.userfeedback.com/my-account/support/' ) . '">' . esc_html__( 'Support', 'userfeedback-lite' ) . '</a>';
		array_unshift( $links, $support );
	} else {
		$support = '<a title="UserFeedback Lite Support" target="_blank" rel="noopener" href="' . esc_url( 'https://wordpress.org/support/plugin/userfeedback-lite/' ) . '">' . esc_html__( 'Support', 'userfeedback-lite' ) . '</a>';
		array_unshift( $links, $support );
	}

	$settings_link = '<a href="' . esc_url( admin_url( 'admin.php?page=userfeedback_settings' ) ) . '">' . esc_html__( 'Settings', 'userfeedback-lite' ) . '</a>';
	array_unshift( $links, $settings_link );

	// If lite, show a link where they can get pro from
	if ( ! userfeedback_is_pro_version() ) {
		$get_pro = '<a title="' . esc_attr__( 'Get UserFeedback Pro', 'userfeedback-lite' ) . '" target="_blank" rel="noopener" href="' . userfeedback_get_upgrade_link( 'all-plugins', 'upgrade-link', 'https://www.userfeedback.com/lite/' ) . '" style="font-weight:700; color: #1da867;">' . esc_html__( 'Get UserFeedback Pro', 'userfeedback-lite' ) . '</a>';
		array_unshift( $links, $get_pro );
	}

	return $links;
}
add_filter( 'plugin_action_links_' . plugin_basename( USERFEEDBACK_PLUGIN_FILE ), 'userfeedback_add_action_links' );

/**
 * Adds one or more classes to the body tag in the dashboard.
 *
 * @param  String $classes Current body classes.
 * @return String          Altered body classes.
 */
function userfeedback_add_admin_body_class( $classes ) {
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : false;
	if ( empty( $screen ) || empty( $screen->id ) || strpos( $screen->id, 'userfeedback' ) === false ) {
		return $classes;
	}

	return "$classes userfeedback_page ";
}
add_filter( 'admin_body_class', 'userfeedback_add_admin_body_class', 10, 1 );


// ----------------------------------------------------
// ---------------- Onboarding Launch ------------------
// ----------------------------------------------------

function userfeedback_onboarding_first_launch()
{
	$surveys = UserFeedback_Survey::all();
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only check of admin page param for first-launch redirect.
	if (userfeedback_screen_is_userfeedback() && isset($_GET['page']) && 'userfeedback_surveys' === sanitize_key( wp_unslash( $_GET['page'] ) ) && empty($surveys)) {
		$surveys_screen_first_visit = userfeedback_get_option('userfeedback_surveys_screen_first_visit', false);
		$userfeedback_onboarding_step = userfeedback_get_option('userfeedback_onboarding_step', false);
		if (!$surveys_screen_first_visit && !$userfeedback_onboarding_step) {
			userfeedback_update_option('userfeedback_surveys_screen_first_visit', true);
			wp_safe_redirect(admin_url('admin.php?page=userfeedback_onboarding'));
			exit();
		}
	}
}
add_action( 'current_screen', 'userfeedback_onboarding_first_launch', 1 );
