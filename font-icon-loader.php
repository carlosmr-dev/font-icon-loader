<?php
/**
 * Plugin Name: Font & Icon Loader
 * Description: Load a local font or Google Fonts and a pinned Font Awesome Free release.
 * Version: 1.0.1
 * Requires at least: 6.0
 * Requires PHP: 7.4
 * Author: Carlos Martínez Romero
 * Author URI: https://carlosmr.com
 * License: GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: font-icon-loader
 * Domain Path: /languages
 */

namespace CarlosMR\cmr_type_icons;

defined( 'ABSPATH' ) || exit;

add_action( 'init', static function () {
    // WordPress 6.8+ discovers Domain Path. Older standalone ZIPs need an es_ES fallback.
    if ( version_compare( get_bloginfo( 'version' ), '6.8', '>=' ) || 'es_ES' !== determine_locale() ) return;
    if ( is_textdomain_loaded( 'font-icon-loader' ) || is_readable( WP_LANG_DIR . '/plugins/font-icon-loader-es_ES.mo' ) ) return;
    load_textdomain( 'font-icon-loader', __DIR__ . '/languages/font-icon-loader-es_ES.mo' );
}, 0 );

function versions() {
    return array( '5.15.4', '6.5.2', '6.7.2' );
}

function allowed() {
    return current_user_can( 'manage_options' ) && current_user_can( 'manage_options' ) ;
}

function options() {
    return (array) get_option( 'cmr_type_icons', array() );
}

add_action( 'admin_menu', static function () {
    if ( ! allowed() ) return;
    add_options_page( 'Font & Icon Loader', __('Fonts and icons', 'font-icon-loader'), 'manage_options', 'cmr-type-icons', static function () {
        if ( ! allowed() ) return;
        $o = options();
        echo '<div class="wrap"><h1>Font & Icon Loader</h1>';
        $notice = 'cmr_type_icons_saved_' . get_current_user_id();
        if ( get_transient( $notice ) ) {
            delete_transient( $notice );
            echo '<div class="notice notice-success"><p>' . esc_html( __('Saved.', 'font-icon-loader') ) . '</p></div>';
        }
        echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '"><input type="hidden" name="action" value="cmr_type_icons">';
        wp_nonce_field( 'cmr_type_icons' );
        echo '<p>' . esc_html( __('Leave the family empty to disable fonts. Google Fonts is external unless a local file is supplied. Icons are served locally.', 'font-icon-loader') ) . '</p>';
        foreach ( array( 'family' => __('Font family', 'font-icon-loader'), 'weights' => __('Weights', 'font-icon-loader'), 'file' => __('Local WOFF2 URL', 'font-icon-loader') ) as $k => $label ) {
            echo '<p><label>' . esc_html( $label ) . '<br><input class="regular-text" name="' . esc_attr( $k ) . '" value="' . esc_attr( $o[$k] ?? ( 'weights' === $k ? '400,700' : '' ) ) . '"></label></p>';
        }
        echo '<p><label><input type="checkbox" name="body"' . checked( ! empty( $o['body'] ), true, false ) . '>' . esc_html( __('Apply to body', 'font-icon-loader') ) . '</label></p>';
        echo '<label>Font Awesome Free <select name="icons"><option value="">' . esc_html( __('Disabled', 'font-icon-loader') ) . '</option>';
        foreach ( versions() as $version ) echo '<option' . selected( $o['icons'] ?? '', $version, false ) . '>' . esc_html( $version ) . '</option>';
        echo '</select></label>';
        submit_button();
        echo '</form></div>';
    } );
} );

add_action( 'admin_post_cmr_type_icons', static function () {
    if ( ! allowed() ) wp_die( 403 );
    check_admin_referer( 'cmr_type_icons' );
    $input = wp_unslash( $_POST );
    $next = array();
    $family = trim( $input['family'] ?? '' );
    $file = esc_url_raw( $input['file'] ?? '', array( 'http', 'https' ) );
    $weights = preg_replace( '/\s+/', '', $input['weights'] ?? '' ) ?: '400';
    if ( ! preg_match( '/^[a-zA-Z0-9 -]{0,80}$/D', $family ) || ! preg_match( '/^[1-9]00(?:,[1-9]00)*$/D', $weights ) ) wp_die( esc_html( __('Check family and weights.', 'font-icon-loader') ) );
    if ( ! empty( $input['file'] ) && ( ! $file || wp_parse_url( $file, PHP_URL_HOST ) !== wp_parse_url( home_url(), PHP_URL_HOST ) || ! preg_match( '~^https?://[a-z0-9.:-]+/[a-z0-9%_./-]+\.woff2$~iD', $file ) ) ) wp_die( esc_html( __('Invalid local URL.', 'font-icon-loader') ) );
    $weights = array_unique( explode( ',', $weights ) );
    sort( $weights );
    $next = compact( 'family', 'file', 'weights' );
    $next['weights'] = implode( ',', $weights );
    $next['body'] = isset( $input['body'] );
    $next['icons'] = in_array( $input['icons'] ?? '', versions(), true ) ? $input['icons'] : '';
    if ( ! update_option( 'cmr_type_icons', $next, false ) && get_option( 'cmr_type_icons' ) !== $next ) {
        wp_die( esc_html( __('Could not save settings.', 'font-icon-loader') ) );
    }
    set_transient( 'cmr_type_icons_saved_' . get_current_user_id(), 1, MINUTE_IN_SECONDS );
    wp_safe_redirect( admin_url( 'options-general.php?page=cmr-type-icons' ) );
    exit;
} );

add_action( 'wp_enqueue_scripts', static function () {
    $o = options();
    if ( in_array( $o['icons'] ?? '', versions(), true ) ) {
        wp_enqueue_style( 'cmr-type-icons-icons', plugins_url( 'assets/' . $o['icons'] . '/all.css', __FILE__ ), array(), $o['icons'] );
    }
    if ( empty( $o['family'] ) ) return;
    $family = $o['family'];
    $url = $o['file'] ? false : 'https://fonts.googleapis.com/css2?family=' . urlencode( $family ) . ':wght@' . str_replace( ',', ';', $o['weights'] ) . '&display=swap';
    wp_register_style( 'cmr-type-icons', $url, array(), '1.0.1' );
    wp_enqueue_style( 'cmr-type-icons' );
    if ( $o['file'] ) {
        $weights = explode( ',', $o['weights'] );
        $range = reset( $weights ) . ( count( $weights ) > 1 ? ' ' . end( $weights ) : '' );
        wp_add_inline_style( 'cmr-type-icons', '@font-face{font-family:"' . $family . '";src:url("' . $o['file'] . '") format("woff2");font-weight:' . $range . ';font-display:swap}' );
    }
    if ( $o['body'] ) wp_add_inline_style( 'cmr-type-icons', 'body{font-family:"' . $family . '",sans-serif}' );
} );
