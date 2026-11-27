<?php

namespace MeuMouse\WC_Custom_Installments\Compatibility;

defined('ABSPATH') || exit;

/**
 * Answer the Plugin Dependencies lookup for this plugin's own slug when the
 * directory cannot.
 *
 * The Pro add-on declares `Requires Plugins: wc-custom-installments`, and from
 * that header WordPress asks api.wordpress.org for the dependency's name,
 * version and description every time the plugins screen or the plugin installer
 * is drawn. While the slug is not indexed yet the API answers 404 — and core
 * does not cache a failed lookup: `get_dependency_api_data()` steps past the
 * `WP_Error` without storing anything, so the request goes out again on every
 * single load of plugins.php and plugin-install.php.
 *
 * Nothing has to be asked of a remote server to answer it. The plugin being
 * described is the one running, so its own header says everything the dependency
 * row needs, and an answer core can cache ends the repeated request.
 *
 * This hooks `plugins_api_result` rather than `plugins_api`, which is the whole
 * point: `plugins_api` runs *before* the request and answering there would keep
 * the directory from ever being asked, so the card and the details modal would
 * never carry the listing's own icon, banners, ratings and install count.
 * `plugins_api_result` sees what the directory said and steps in only when it
 * errored. Once the listing is indexed this class goes quiet on its own.
 *
 * @since 6.1.0
 * @version 6.2.0
 * @package MeuMouse\WC_Custom_Installments\Compatibility
 * @author MeuMouse.com
 */
class Dependency_Api {

	/**
	 * Register the filter.
	 *
	 * `plugins_api` only ever runs in the admin, and the dependency pass itself
	 * is read on plugins.php and plugin-install.php — both well after `init`,
	 * where this class is built.
	 *
	 * @since 6.1.0
	 * @version 6.2.0
	 * @return void
	 */
	public function __construct() {
		if ( ! is_admin() ) {
			return;
		}

		add_filter( 'plugins_api_result', array( $this, 'answer_own_slug' ), 10, 3 );
	}


	/**
	 * Stand in for the directory when it could not describe this plugin.
	 *
	 * @since 6.1.0
	 * @version 6.2.0
	 * @param object|array|\WP_Error $result What the directory answered.
	 * @param string $action The information being requested.
	 * @param object $args Request arguments, carrying the slug.
	 * @return object|array|\WP_Error
	 */
	public function answer_own_slug( $result, $action, $args ) {
		// Let every other kind of request through.
		if ( 'plugin_information' !== $action ) {
			return $result;
		}

		// Whatever the directory had to say wins: it knows the listing's icon,
		// banners, ratings and download link, and this class knows none of them.
		if ( ! is_wp_error( $result ) ) {
			return $result;
		}

		$slug = is_object( $args ) && isset( $args->slug ) ? $args->slug : '';

		if ( WC_CUSTOM_INSTALLMENTS_SLUG !== $slug ) {
			return $result;
		}

		return $this->plugin_information();
	}


	/**
	 * Build the response from the plugin's own header.
	 *
	 * Every field the details modal reads is declared, because an absent one
	 * surfaces as an undefined property notice on PHP 8. The counts stay at zero
	 * and the download link empty: there are no directory ratings to report, and
	 * this is what the plugin knows without asking anyone.
	 *
	 * @since 6.1.0
	 * @return object
	 */
	protected function plugin_information() {
		if ( ! function_exists('get_plugin_data') ) {
			require_once ABSPATH . 'wp-admin/includes/plugin.php';
		}

		// Translated, so an English store reads the bundled en_US header; and
		// without markup, which would append the author to the description.
		$plugin = get_plugin_data( WC_CUSTOM_INSTALLMENTS_FILE, false, true );

		// "Tested up to" belongs to readme.txt and nowhere else - declaring it
		// in the plugin header as well is refused by the review, because the
		// two then drift apart on a later release. The directory reads it from
		// the readme, so this does too.
		$readme = get_file_data( dirname( WC_CUSTOM_INSTALLMENTS_FILE ) . '/readme.txt', array( 'tested' => 'Tested up to' ) );

		$icon = WC_CUSTOM_INSTALLMENTS_ASSETS . 'brand/logo.svg';

		// The directory reports the author as a link, and the details modal
		// prints whatever it is given.
		$author = $plugin['Author'];

		if ( '' !== $plugin['AuthorURI'] && '' !== $author ) {
			$author = sprintf( '<a href="%s">%s</a>', esc_url( $plugin['AuthorURI'] ), $author );
		}

		return (object) array(
			'name'              => $plugin['Name'],
			'slug'              => WC_CUSTOM_INSTALLMENTS_SLUG,
			'version'           => $plugin['Version'],
			'author'            => $author,
			'requires'          => $plugin['RequiresWP'],
			'requires_php'      => $plugin['RequiresPHP'],
			'tested'            => $readme['tested'],
			'homepage'          => $plugin['PluginURI'],
			'short_description' => $plugin['Description'],
			'sections'          => array( 'description' => wpautop( $plugin['Description'] ) ),
			'icons'             => array(
				'svg'     => $icon,
				'default' => $icon,
			),
			'banners'           => array(),
			'contributors'      => array(),
			'donate_link'       => '',
			'download_link'     => '',
			'ratings'           => array(),
			'num_ratings'       => 0,
			'rating'            => 0,
		);
	}
}
