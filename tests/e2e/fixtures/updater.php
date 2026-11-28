<?php
$command = $argv[1] ?? '';
if ( 'offer-addon-update' === $command ) {
    define( 'SURVEYJS_VERSION', '99.0.0' );
}
require '/var/www/html/wp-load.php'; // phpcs:ignore WordPressVIPMinimum.Files.IncludingFile.NotAbsolutePath -- absolute path of WordPress in the demo container; the script is piped to php over stdin, so it has no __DIR__.
if ( ! defined( 'ABSPATH' ) ) exit;
require_once ABSPATH . 'wp-admin/includes/plugin.php';

$result = array();
if ( 'offer-base-update' === $command ) {
    $checked = array();
    foreach ( get_plugins() as $file => $data ) {
        $checked[ $file ] = $data['Version'];
    }
    $updates = (object) array(
        'last_checked' => time(),
        'checked'      => $checked,
        'response'     => array(
            SurveyJS_Addon_Updater::BASE => (object) array(
                'slug'        => 'surveyjs',
                'plugin'      => SurveyJS_Addon_Updater::BASE,
                'new_version' => '99.0.0',
                'package'     => '',
                'url'         => 'https://wordpress.org/plugins/surveyjs/',
            ),
        ),
        'no_update'    => array(),
        'translations' => array(),
    );
    set_site_transient( 'update_plugins', $updates );
} elseif ( 'offer-addon-update' === $command ) {
    delete_site_transient( 'update_plugins' );
    add_filter(
        'pre_http_request',
        function ( $pre, $args, $url ) {
            if ( false === strpos( $url, 'api.wordpress.org/plugins/update-check/' ) ) {
                return $pre;
            }
            return array(
                'headers'  => array(),
                'body'     => wp_json_encode( array( 'plugins' => array(), 'translations' => array(), 'no_update' => array() ) ),
                'response' => array( 'code' => 200, 'message' => 'OK' ),
                'cookies'  => array(),
                'filename' => null,
            );
        },
        10,
        3
    );
    wp_update_plugins();
    require_once ABSPATH . 'wp-admin/includes/plugin-install.php';
    $offer = get_site_transient( 'update_plugins' )->response[ SurveyJS_Addon_Updater::addon_plugin() ] ?? null;
    $details = plugins_api( 'plugin_information', array( 'slug' => 'surveyjs-forms-addon' ) );
    $result = array(
        'offer'   => $offer ? array( 'new_version' => $offer->new_version, 'icons' => $offer->icons ) : null,
        'details' => is_wp_error( $details ) ? null : $details->icons,
    );
} elseif ( 'clear-base-update' === $command ) {
    delete_site_transient( 'update_plugins' );
}
echo wp_json_encode(
    array(
        'composer' => SurveyJS_Addon_Updater::composer(),
        'enabled'  => SurveyJS_Addon_Updater::enabled(),
    ) + $result
), "\n";
