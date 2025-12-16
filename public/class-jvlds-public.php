<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class JVLDS_Public {

    private $option_name = 'jvlds_settings';

    public function __construct() {
        add_action( 'login_enqueue_scripts', array( $this, 'enqueue_styles' ) );
    }

    public function enqueue_styles() {

        wp_enqueue_style(
            'jvlds-login-css',
            plugin_dir_url( __FILE__ ) . 'css/login.css',
            array(),
            '1.0.1'
        );

        // Load settings
        $s = get_option( $this->option_name, array() );

        $bg   = isset( $s['bg_color'] ) ? sanitize_hex_color( $s['bg_color'] ) : '#000000';
        $btn  = isset( $s['btn_color'] ) ? sanitize_hex_color( $s['btn_color'] ) : '#000000';
        $logo = isset( $s['logo'] ) ? esc_url( $s['logo'] ) : '';

        // Build CSS safely
        $css  = 'body.login { background-color: ' . esc_attr( $bg ) . '; }';
        $css .= '.wp-core-ui .button-primary { background: ' . esc_attr( $btn ) . ' !important; border-color: ' . esc_attr( $btn ) . ' !important; }';

        if ( ! empty( $logo ) ) {
            $css .= '.login h1 a { background-image: url(' . esc_url( $logo ) . ') !important; background-size: contain !important; width:200px !important; height:80px !important; }';
        }

        wp_add_inline_style( 'jvlds-login-css', $css );
    }
}
