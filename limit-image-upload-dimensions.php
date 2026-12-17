<?php
/**
 * Plugin Name: Limit Image Upload Dimensions
 * Plugin URI: https://carlosmr.com
 * Description: Reject new raster image uploads exceeding configurable pixel dimensions.
 * Version: 0.1.0
 * Requires at least: 6.0
 * Requires PHP: 7.4
 * Author: Carlos Martínez Romero
 * Author URI: https://carlosmr.com
 * License: GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: limit-image-upload-dimensions
 * Domain Path: /languages
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

add_action( 'init', 'cmr_liud_load_textdomain', 0 );

function cmr_liud_load_textdomain() {
    load_plugin_textdomain( 'limit-image-upload-dimensions', false, dirname( plugin_basename( __FILE__ ) ) . '/languages' );
}

add_action( 'admin_init', 'cmr_liud_settings' );
add_filter( 'wp_handle_upload_prefilter', 'cmr_liud_check_upload' );
add_filter( 'wp_handle_sideload_prefilter', 'cmr_liud_check_upload' );

function cmr_liud_values() {
    $saved = get_option( 'cmr_liud_settings', array() );
    $values = array( 'width' => 4096, 'height' => 4096 );
    foreach ( $values as $key => $default ) {
        if ( is_array( $saved ) && isset( $saved[ $key ] ) && cmr_liud_valid_number( $saved[ $key ] ) ) {
            $values[ $key ] = (int) $saved[ $key ];
        }
    }
    return $values;
}

function cmr_liud_valid_number( $value ) {
    return ( is_int( $value ) || is_string( $value ) ) && preg_match( '/^(0|[1-9][0-9]{0,5})$/D', (string) $value ) && (int) $value <= 100000;
}

function cmr_liud_sanitize( $input ) {
    $values = cmr_liud_values();
    foreach ( $values as $key => $previous ) {
        if ( ! is_array( $input ) || ! isset( $input[ $key ] ) || ! cmr_liud_valid_number( $input[ $key ] ) ) {
            add_settings_error( 'cmr_liud_settings', 'cmr_liud_invalid_' . $key, __( 'Enter a whole number between 0 and 100000. The previous setting has been kept.', 'limit-image-upload-dimensions' ) );
            continue;
        }
        $values[ $key ] = (int) $input[ $key ];
    }
    return $values;
}

function cmr_liud_settings() {
    register_setting( 'general', 'cmr_liud_settings', array( 'type' => 'array', 'sanitize_callback' => 'cmr_liud_sanitize' ) );
    add_settings_section( 'cmr_liud_section', __( 'Limit Image Upload Dimensions', 'limit-image-upload-dimensions' ), '__return_false', 'general' );
    add_settings_field( 'cmr_liud_width', __( 'Maximum width (pixels)', 'limit-image-upload-dimensions' ), 'cmr_liud_field', 'general', 'cmr_liud_section', array( 'label_for' => 'cmr_liud_width', 'key' => 'width' ) );
    add_settings_field( 'cmr_liud_height', __( 'Maximum height (pixels)', 'limit-image-upload-dimensions' ), 'cmr_liud_field', 'general', 'cmr_liud_section', array( 'label_for' => 'cmr_liud_height', 'key' => 'height' ) );
}

function cmr_liud_field( $args ) {
    $key = $args['key'];
    $values = cmr_liud_values();
    echo '<input id="cmr_liud_' . esc_attr( $key ) . '" type="number" min="0" max="100000" step="1" name="cmr_liud_settings[' . esc_attr( $key ) . ']" value="' . esc_attr( $values[ $key ] ) . '" aria-describedby="cmr_liud_' . esc_attr( $key ) . '_help" />';
    echo '<p class="description" id="cmr_liud_' . esc_attr( $key ) . '_help">' . esc_html__( 'Zero means unlimited. Existing files are not changed.', 'limit-image-upload-dimensions' ) . '</p>';
}

function cmr_liud_check_upload( $file ) {
    if ( ! empty( $file['error'] ) || empty( $file['tmp_name'] ) || ! is_string( $file['tmp_name'] ) ) {
        return $file;
    }
    $limits = cmr_liud_values();
    if ( ! $limits['width'] && ! $limits['height'] ) {
        return $file;
    }
    $size = wp_getimagesize( $file['tmp_name'] );
    if ( false === $size ) {
        return $file;
    }
    if ( $limits['width'] && $size[0] > $limits['width'] ) {
        /* translators: %d: Maximum permitted image width in pixels. */
        $file['error'] = sprintf( __( 'The image exceeds the maximum width of %d pixels.', 'limit-image-upload-dimensions' ), $limits['width'] );
    } elseif ( $limits['height'] && $size[1] > $limits['height'] ) {
        /* translators: %d: Maximum permitted image height in pixels. */
        $file['error'] = sprintf( __( 'The image exceeds the maximum height of %d pixels.', 'limit-image-upload-dimensions' ), $limits['height'] );
    }
    return $file;
}
