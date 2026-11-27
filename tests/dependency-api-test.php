<?php

/**
 * The answer the Pro add-on's dependency lookup gets for this plugin's slug.
 *
 * The Pro add-on declares `Requires Plugins: wc-custom-installments`, so every
 * load of plugins.php asks the directory about this plugin. Two things here fail
 * without saying anything. Hooking `plugins_api` instead of `plugins_api_result`
 * would answer *before* the directory is asked, and the dependency card would
 * silently lose the listing's icon, banners, ratings and install count — forever,
 * with nothing to point at. And the details modal prints whatever it is given,
 * so a field this class forgets to declare surfaces as an undefined property
 * notice on the card, nowhere near this file.
 *
 * Run it with any PHP 8.1+ binary:
 *
 *   php tests/dependency-api-test.php
 *
 * @since 6.2.0
 */

$GLOBALS['wcci_test_is_admin'] = true;

/**
 * Whether this is an admin request.
 *
 * Defined before the bootstrap, whose own stub always answers false: the class
 * under test registers nothing outside the admin, and both sides of that are
 * being checked here.
 *
 * @return bool
 */
function is_admin() {
	return (bool) $GLOBALS['wcci_test_is_admin'];
}

require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/../admin/src/Compatibility/Dependency_Api.php';

use MeuMouse\WC_Custom_Installments\Compatibility\Dependency_Api;

$passed = 0;
$failed = 0;

/**
 * Assert that two values match.
 *
 * @param string $label | What is being checked
 * @param mixed $expected | Expected value
 * @param mixed $actual | Actual value
 * @return void
 */
function check( $label, $expected, $actual ) {
	global $passed, $failed;

	if ( $expected === $actual ) {
		$passed++;
		printf( "  PASS  %s%s", $label, PHP_EOL );

		return;
	}

	$failed++;
	printf(
		"  FAIL  %s%s          expected: %s%s          actual:   %s%s",
		$label,
		PHP_EOL,
		var_export( $expected, true ),
		PHP_EOL,
		var_export( $actual, true ),
		PHP_EOL
	);
}

echo PHP_EOL, 'Where the handler is registered', PHP_EOL;

$GLOBALS['wp_test_filters'] = array();

$dependency_api = new Dependency_Api();

check( 'it filters the directory\'s answer, not the request', true, isset( $GLOBALS['wp_test_filters']['plugins_api_result'][10] ) );
check( 'so the directory is still asked', false, isset( $GLOBALS['wp_test_filters']['plugins_api'] ) );

$GLOBALS['wcci_test_is_admin'] = false;
$GLOBALS['wp_test_filters'] = array();

new Dependency_Api();

check( 'and nothing is registered outside the admin', array(), $GLOBALS['wp_test_filters'] );

$GLOBALS['wcci_test_is_admin'] = true;

echo PHP_EOL, 'What the directory says wins', PHP_EOL;

$args = (object) array( 'slug' => 'wc-custom-installments' );

// Once the listing is indexed this is every call: the directory knows the icon,
// the banners, the ratings and the download link, and this class knows none of
// them. Standing in for a working answer would be a regression nobody notices.
$from_directory = (object) array(
	'name' => 'Custom Installments for WooCommerce',
	'slug' => 'wc-custom-installments',
	'version' => '6.2.0',
	'num_ratings' => 42,
	'download_link' => 'https://downloads.wordpress.org/plugin/wc-custom-installments.6.2.0.zip',
);

$answer = $dependency_api->answer_own_slug( $from_directory, 'plugin_information', $args );

check( 'a directory answer passes through untouched', $from_directory, $answer );
check( 'with its rating count', 42, $answer->num_ratings );
check( 'and its package link', 'https://downloads.wordpress.org/plugin/wc-custom-installments.6.2.0.zip', $answer->download_link );

echo PHP_EOL, 'Standing in when the lookup failed', PHP_EOL;

$not_found = new WP_Error( 'plugins_api_failed', 'Plugin not found.' );
$alone = $dependency_api->answer_own_slug( $not_found, 'plugin_information', $args );

// Read from the header rather than written down here: the release rewrites the
// header, and a version pinned in a test would start failing on the next bump
// for no reason anyone could act on.
$header_version = get_file_data( WC_CUSTOM_INSTALLMENTS_FILE, array( 'version' => 'Version' ), 'plugin' )['version'];

// The header is authored in English, which is what the directory reads; a
// Brazilian store gets the Portuguese name from the pt_BR catalogue, which the
// harness does not load.
check( 'it answers from the plugin header', 'Custom Installments for WooCommerce', $alone->name );
check( 'with the running version', $header_version, $alone->version );
check( 'under this plugin\'s slug', 'wc-custom-installments', $alone->slug );
check( 'crediting the author', true, str_contains( (string) $alone->author, 'MeuMouse.com' ) );
check( 'and it describes the plugin', true, isset( $alone->sections['description'] ) && '' !== $alone->sections['description'] );
check( 'with no download link, because the plugin is already installed', '', $alone->download_link );

// Every field the details modal reads has to be declared: an absent one is an
// undefined property notice on PHP 8, printed onto the dependency card.
foreach ( array( 'name', 'slug', 'version', 'author', 'requires', 'requires_php', 'tested', 'homepage', 'short_description', 'sections', 'icons', 'banners', 'contributors', 'donate_link', 'download_link', 'ratings', 'num_ratings', 'rating' ) as $field ) {
	check( sprintf( '"%s" is declared', $field ), true, property_exists( $alone, $field ) );
}

// The plugin is served by the directory now, so the modal may link to its page.
check( 'it is no longer flagged as hosted outside the directory', false, property_exists( $alone, 'external' ) );

echo PHP_EOL, 'Every other lookup is left alone', PHP_EOL;

$other_slug = $dependency_api->answer_own_slug( $not_found, 'plugin_information', (object) array( 'slug' => 'woocommerce' ) );

check( 'another plugin\'s failed lookup stays failed', $not_found, $other_slug );
check( 'and so does another kind of request', $not_found, $dependency_api->answer_own_slug( $not_found, 'query_plugins', $args ) );

printf( '%s%d passed, %d failed%s%s', PHP_EOL, $passed, $failed, PHP_EOL, PHP_EOL );

exit( $failed > 0 ? 1 : 0 );
