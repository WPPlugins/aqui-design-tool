<?php
/**
 * Plugin Name:       aqui Design Tool
 * Description:       Homeowners upload a yard photo and see a design on your website. Connects your site to your aqui account. No code to paste.
 * Version:           1.0.0
 * Requires at least: 5.8
 * Requires PHP:      7.4
 * Author:            aqui
 * Author URI:        https://aquihere.com/
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       aqui-design-tool
 *
 * What this plugin does, all of it:
 *
 *   1. Adds one screen, "aqui", with one button: Connect to aqui.
 *   2. Connect sends the owner's browser to aquihere.com, where they sign in
 *      to their aqui account and say yes. aquihere.com sends the browser back
 *      with the account's public code.
 *   3. From then on it adds one script tag to the footer of every page of the
 *      site, which loads the aqui design button for that account.
 *
 * What it never does: it makes no request of its own to any server, from PHP,
 * at any time. It stores no password, key or token. The only thing it keeps
 * is the account's public code, which is also printed in the page.
 *
 * Nothing is sent to aqui, and nothing is loaded from aqui, until the site's
 * owner presses Connect and says yes.
 *
 * @package AquiDesignTool
 */

defined( 'ABSPATH' ) || exit;

define( 'AQUIDT_VERSION', '1.0.0' );
define( 'AQUIDT_FILE', __FILE__ );

/** The option holding the connection: array( 'slug' => string, 'connected_at' => int ). */
const AQUIDT_OPTION = 'aquidt_connection';

/** The admin screen's page name. Also where aquihere.com sends the browser back to. */
const AQUIDT_PAGE = 'aqui-design-tool';

/** The handle of the one script this plugin adds to the site. */
const AQUIDT_HANDLE = 'aquidt-button';

/** An aqui account's public code: lower-case letters, digits and hyphens. */
const AQUIDT_SLUG_PATTERN = '/^[a-z0-9][a-z0-9-]{1,62}$/';

/**
 * Where Connect sends the owner. A developer testing against a local copy of
 * aqui can define AQUIDT_CONNECT_URL in wp-config.php.
 *
 * @return string
 */
function aquidt_connect_url() {
	return defined( 'AQUIDT_CONNECT_URL' ) ? (string) AQUIDT_CONNECT_URL : 'https://aquihere.com/connect/wordpress';
}

/**
 * The aqui button's script. It is aqui's own file, served by aqui, and it is
 * the same file a site gets by pasting aqui's install code by hand. A
 * developer can define AQUIDT_SCRIPT_URL in wp-config.php.
 *
 * @return string
 */
function aquidt_script_url() {
	return defined( 'AQUIDT_SCRIPT_URL' ) ? (string) AQUIDT_SCRIPT_URL : 'https://design.aquihere.com/v1.js';
}

/**
 * The connected account's public code, or an empty string when not connected.
 *
 * @return string
 */
function aquidt_slug() {
	$connection = get_option( AQUIDT_OPTION );
	$slug       = is_array( $connection ) && isset( $connection['slug'] ) ? (string) $connection['slug'] : '';
	return preg_match( AQUIDT_SLUG_PATTERN, $slug ) ? $slug : '';
}

/**
 * This plugin's admin screen, optionally with extra query values.
 *
 * @param array $args Query values to add.
 * @return string
 */
function aquidt_page_url( $args = array() ) {
	return add_query_arg( array_merge( array( 'page' => AQUIDT_PAGE ), $args ), admin_url( 'admin.php' ) );
}

/* -------------------------------------------------------------------------
 * The button on the site
 * ---------------------------------------------------------------------- */

/**
 * Adds aqui's script to the footer of every page, once the site is connected.
 */
function aquidt_enqueue_button() {
	if ( '' === aquidt_slug() ) {
		return;
	}
	// No version: the file is aqui's and changes on aqui's side, so a version
	// in the address would only stop it being shared between sites.
	wp_enqueue_script( // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion
		AQUIDT_HANDLE,
		aquidt_script_url(),
		array(),
		null,
		array(
			'in_footer' => true,
			'strategy'  => 'async',
		)
	);
}
add_action( 'wp_enqueue_scripts', 'aquidt_enqueue_button' );

/**
 * Gives the script tag what aqui's button needs: which account it is for, and
 * marks that ask caching and speed plugins to leave this one tag alone. A
 * button held back until the visitor scrolls, or folded into another file,
 * does not know which account it belongs to.
 *
 * @param string $tag    The script tag.
 * @param string $handle The script's handle.
 * @return string
 */
function aquidt_button_tag( $tag, $handle ) {
	if ( AQUIDT_HANDLE !== $handle ) {
		return $tag;
	}
	$slug = aquidt_slug();
	if ( '' === $slug ) {
		return $tag;
	}
	$extra = sprintf( ' data-partner="%s" data-no-optimize="1" data-cfasync="false" data-wpmeteor-nooptimize="true" nowprocket', esc_attr( $slug ) );
	if ( false === strpos( $tag, ' async' ) ) {
		$extra .= ' async';
	}
	// Only the first tag: WordPress may print an inline tag before or after it.
	$position = strpos( $tag, '<script' );
	if ( false === $position ) {
		return $tag;
	}
	return substr_replace( $tag, '<script' . $extra, $position, strlen( '<script' ) );
}
add_filter( 'script_loader_tag', 'aquidt_button_tag', 10, 2 );

/**
 * Adds aqui's script to another plugin's list of scripts to leave alone.
 *
 * @param mixed $excluded The list so far.
 * @return array
 */
function aquidt_leave_alone( $excluded ) {
	$excluded   = is_array( $excluded ) ? $excluded : array();
	$excluded[] = aquidt_script_url();
	return $excluded;
}
add_filter( 'rocket_delay_js_exclusions', 'aquidt_leave_alone' );
add_filter( 'rocket_exclude_defer_js', 'aquidt_leave_alone' );
add_filter( 'litespeed_optm_js_defer_exc', 'aquidt_leave_alone' );
add_filter( 'litespeed_optimize_js_excludes', 'aquidt_leave_alone' );
add_filter( 'perfmatters_delay_js_exclusions', 'aquidt_leave_alone' );

/**
 * The same request for plugins that keep their list by the script's handle.
 *
 * @param mixed $excluded The handles so far.
 * @return array
 */
function aquidt_leave_handle_alone( $excluded ) {
	$excluded   = is_array( $excluded ) ? $excluded : array();
	$excluded[] = AQUIDT_HANDLE;
	return $excluded;
}
add_filter( 'sgo_js_async_exclude', 'aquidt_leave_handle_alone' );
add_filter( 'sgo_javascript_combine_exclude', 'aquidt_leave_handle_alone' );
add_filter( 'sgo_js_minify_exclude', 'aquidt_leave_handle_alone' );

/**
 * And for Autoptimize, which keeps its list as one comma-separated line.
 *
 * @param mixed $excluded The list so far.
 * @return string
 */
function aquidt_leave_alone_in_line( $excluded ) {
	$excluded = is_string( $excluded ) ? $excluded : '';
	$host     = (string) wp_parse_url( aquidt_script_url(), PHP_URL_HOST );
	if ( '' === $host ) {
		return $excluded;
	}
	return '' === $excluded ? $host : $excluded . ', ' . $host;
}
add_filter( 'autoptimize_filter_js_exclude', 'aquidt_leave_alone_in_line' );

/**
 * Clears the common caching plugins, so a page saved before the site was
 * connected (or disconnected) is not what visitors keep getting. Each call is
 * made only if that plugin is there. A cache kept by the hosting company
 * itself cannot be reached from here.
 */
function aquidt_clear_caches() {
	if ( function_exists( 'rocket_clean_domain' ) ) {
		rocket_clean_domain();
	}
	if ( has_action( 'litespeed_purge_all' ) ) {
		do_action( 'litespeed_purge_all' ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound
	}
	if ( function_exists( 'w3tc_flush_all' ) ) {
		w3tc_flush_all();
	}
	if ( function_exists( 'wp_cache_clear_cache' ) ) {
		wp_cache_clear_cache();
	}
	if ( function_exists( 'wpfc_clear_all_cache' ) ) {
		wpfc_clear_all_cache( true );
	}
	if ( function_exists( 'sg_cachepress_purge_cache' ) ) {
		sg_cachepress_purge_cache();
	}
	if ( has_action( 'cache_enabler_clear_complete_cache' ) ) {
		do_action( 'cache_enabler_clear_complete_cache' ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound
	}
	if ( class_exists( 'autoptimizeCache' ) && is_callable( array( 'autoptimizeCache', 'clearall' ) ) ) {
		autoptimizeCache::clearall();
	}
}

/* -------------------------------------------------------------------------
 * The admin screen
 * ---------------------------------------------------------------------- */

/**
 * Adds "aqui" to the admin menu.
 */
function aquidt_menu() {
	// A plain dot, drawn here so no image is fetched. WordPress colours it.
	$icon = 'data:image/svg+xml;base64,' . base64_encode( '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><circle cx="10" cy="10" r="6" fill="black"/></svg>' ); // phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions.obfuscation_base64_encode
	$hook = add_menu_page(
		__( 'aqui Design Tool', 'aqui-design-tool' ),
		'aqui',
		'manage_options',
		AQUIDT_PAGE,
		'aquidt_render_page',
		$icon,
		81
	);
	if ( $hook ) {
		add_action( 'load-' . $hook, 'aquidt_handle_return' );
	}
}
add_action( 'admin_menu', 'aquidt_menu' );

/**
 * Loads the screen's stylesheet, on this plugin's screen only.
 *
 * @param string $hook The current admin screen.
 */
function aquidt_admin_styles( $hook ) {
	if ( 'toplevel_page_' . AQUIDT_PAGE !== $hook ) {
		return;
	}
	wp_enqueue_style( 'aquidt-admin', plugins_url( 'assets/admin.css', AQUIDT_FILE ), array(), AQUIDT_VERSION );
}
add_action( 'admin_enqueue_scripts', 'aquidt_admin_styles' );

/**
 * A link to the screen from the Plugins list.
 *
 * @param array $links The plugin's links.
 * @return array
 */
function aquidt_plugin_links( $links ) {
	$label = '' === aquidt_slug() ? __( 'Connect to aqui', 'aqui-design-tool' ) : __( 'Open aqui', 'aqui-design-tool' );
	array_unshift( $links, sprintf( '<a href="%s">%s</a>', esc_url( aquidt_page_url() ), esc_html( $label ) ) );
	return $links;
}
add_filter( 'plugin_action_links_' . plugin_basename( AQUIDT_FILE ), 'aquidt_plugin_links' );

/**
 * After the plugin is switched on by itself, go straight to its one screen.
 */
function aquidt_activated() {
	set_transient( 'aquidt_just_activated', 1, 60 );
}
register_activation_hook( AQUIDT_FILE, 'aquidt_activated' );

/**
 * The redirect for aquidt_activated(). Skipped when several plugins were
 * switched on together, where WordPress shows its own summary.
 */
function aquidt_after_activation() {
	if ( ! get_transient( 'aquidt_just_activated' ) ) {
		return;
	}
	delete_transient( 'aquidt_just_activated' );
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- reads a flag WordPress itself adds; nothing is changed.
	if ( isset( $_GET['activate-multi'] ) || wp_doing_ajax() || ! current_user_can( 'manage_options' ) ) {
		return;
	}
	wp_safe_redirect( aquidt_page_url() );
	exit;
}
add_action( 'admin_init', 'aquidt_after_activation' );

/* -------------------------------------------------------------------------
 * Connect and disconnect
 * ---------------------------------------------------------------------- */

/**
 * The one-time value for the admin who pressed Connect. It is kept for that
 * admin only, for fifteen minutes, and is used up by the first answer.
 *
 * @return string
 */
function aquidt_state_key() {
	return 'aquidt_state_' . get_current_user_id();
}

/**
 * Lets WordPress's safe redirect go to aqui, and nowhere else new.
 *
 * @param array $hosts The hosts a safe redirect may go to.
 * @return array
 */
function aquidt_allow_connect_host( $hosts ) {
	$host = wp_parse_url( aquidt_connect_url(), PHP_URL_HOST );
	if ( $host ) {
		$hosts[] = $host;
	}
	return $hosts;
}

/**
 * Connect was pressed: send the owner to aquihere.com to say yes.
 *
 * What goes with them, in the address: this site's home address, the address
 * of this screen to come back to, and a one-time value made here. Nothing else.
 */
function aquidt_start_connect() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You are not allowed to connect this site.', 'aqui-design-tool' ), '', array( 'response' => 403 ) );
	}
	check_admin_referer( 'aquidt_connect' );

	$state = wp_generate_password( 40, false );
	set_transient( aquidt_state_key(), $state, 15 * MINUTE_IN_SECONDS );

	$target = add_query_arg(
		array(
			'site'   => rawurlencode( home_url( '/' ) ),
			'return' => rawurlencode( aquidt_page_url() ),
			'state'  => rawurlencode( $state ),
		),
		aquidt_connect_url()
	);

	add_filter( 'allowed_redirect_hosts', 'aquidt_allow_connect_host' );
	wp_safe_redirect( $target );
	exit;
}
add_action( 'admin_post_aquidt_connect', 'aquidt_start_connect' );

/**
 * The owner is back from aquihere.com. Runs before this plugin's screen is
 * drawn, and only on this plugin's screen.
 *
 * The answer is accepted only if it carries the one-time value this site gave
 * this admin when they pressed Connect. That value is what proves the answer
 * belongs to a Connect they started, so it does the job a nonce would.
 */
function aquidt_handle_return() {
	// phpcs:disable WordPress.Security.NonceVerification.Recommended -- the one-time state checked below is the proof.
	$has_answer = isset( $_GET['aqui_slug'] ) || isset( $_GET['aqui_state'] );
	$cancelled  = isset( $_GET['aqui_cancelled'] );
	if ( ! $has_answer && ! $cancelled ) {
		return;
	}
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$expected = get_transient( aquidt_state_key() );
	delete_transient( aquidt_state_key() );

	if ( $cancelled && ! $has_answer ) {
		wp_safe_redirect( aquidt_page_url() );
		exit;
	}

	$state = isset( $_GET['aqui_state'] ) ? sanitize_text_field( wp_unslash( $_GET['aqui_state'] ) ) : '';
	$slug  = isset( $_GET['aqui_slug'] ) ? sanitize_text_field( wp_unslash( $_GET['aqui_slug'] ) ) : '';
	// phpcs:enable WordPress.Security.NonceVerification.Recommended

	$good_state = is_string( $expected ) && '' !== $expected && hash_equals( $expected, $state );
	if ( ! $good_state || ! preg_match( AQUIDT_SLUG_PATTERN, $slug ) ) {
		wp_safe_redirect( aquidt_page_url( array( 'aquidt_notice' => 'retry' ) ) );
		exit;
	}

	update_option(
		AQUIDT_OPTION,
		array(
			'slug'         => $slug,
			'connected_at' => time(),
		),
		true
	);
	aquidt_clear_caches();

	wp_safe_redirect( aquidt_page_url( array( 'aquidt_notice' => 'connected' ) ) );
	exit;
}

/**
 * "Take it off" was pressed: forget the account and stop adding the button.
 */
function aquidt_disconnect() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You are not allowed to change this site.', 'aqui-design-tool' ), '', array( 'response' => 403 ) );
	}
	check_admin_referer( 'aquidt_disconnect' );

	delete_option( AQUIDT_OPTION );
	aquidt_clear_caches();

	wp_safe_redirect( aquidt_page_url( array( 'aquidt_notice' => 'disconnected' ) ) );
	exit;
}
add_action( 'admin_post_aquidt_disconnect', 'aquidt_disconnect' );

/**
 * Draws the screen.
 */
function aquidt_render_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	// phpcs:disable WordPress.Security.NonceVerification.Recommended -- these two only choose what is shown; nothing is changed.
	$notice = isset( $_GET['aquidt_notice'] ) ? sanitize_key( wp_unslash( $_GET['aquidt_notice'] ) ) : '';
	$view   = isset( $_GET['aquidt_view'] ) ? sanitize_key( wp_unslash( $_GET['aquidt_view'] ) ) : '';
	// phpcs:enable WordPress.Security.NonceVerification.Recommended
	$slug = aquidt_slug();

	require plugin_dir_path( AQUIDT_FILE ) . 'includes/screen.php';
}
