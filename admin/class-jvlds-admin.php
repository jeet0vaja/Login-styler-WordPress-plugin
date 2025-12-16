<?php
/**
 * Admin Class for JV Login Design Styler Lite
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}

class JVLDS_Admin {

    private $option_name = 'jvlds_settings';

    public function __construct() {

        add_action( 'admin_menu', array( $this, 'add_menu_page' ) );
        add_action( 'admin_init', array( $this, 'register_settings' ) );
        add_action( 'admin_enqueue_scripts', array( $this, 'admin_styles' ) );
    }

    /**
     * Add settings page to admin menu
     */
    public function add_menu_page() {

        add_menu_page(
            __( 'Login Styler Settings', 'jv-login-design-styler-lite' ),
            __( 'Login Styler', 'jv-login-design-styler-lite' ),
            'manage_options',
            'jvlds-login-styler',
            array( $this, 'settings_page' ),
            'dashicons-admin-customizer',
            81
        );
    }

    /**
     * Register plugin settings with sanitization
     */
    public function register_settings() {

        register_setting(
            'jvlds_settings_group',
            $this->option_name,
            array(
                'sanitize_callback' => array( $this, 'sanitize_settings' )
            )
        );
    }

    /**
     * Sanitize all settings safely
     */
    public function sanitize_settings( $settings ) {

        $sanitized = array();

        // Background color
        if ( isset( $settings['bg_color'] ) ) {
            $sanitized['bg_color'] = sanitize_hex_color( $settings['bg_color'] );
        }

        // Logo URL
        if ( isset( $settings['logo'] ) ) {
            $sanitized['logo'] = esc_url_raw( $settings['logo'] );
        }

        // Button color
        if ( isset( $settings['btn_color'] ) ) {
            $sanitized['btn_color'] = sanitize_hex_color( $settings['btn_color'] );
        }

        // ❌ REMOVE — custom CSS not allowed by WordPress Review Team

        return $sanitized;
    }

    /**
     * Load admin CSS
     */
    public function admin_styles( $hook ) {

        // Correct page slug check
        if ( $hook === 'toplevel_page_jvlds-login-styler' ) {
            wp_enqueue_style(
                'jvlds-admin-css',
                plugin_dir_url( __FILE__ ) . '../assets/css/jvlds-admin.css',
                array(),
                '1.0.1'
            );
        }
    }

    /**
     * Settings Page
     */
    public function settings_page() {

        if ( ! current_user_can( 'manage_options' ) ) {
            return;
        }

        $settings = get_option( $this->option_name, array() );

        // Escape values for safe output to form
        $settings = wp_parse_args( $settings, array(
            'bg_color' => '#000000',
            'btn_color' => '#000000',
            'logo' => '',
        ) );

        include 'views/settings-page.php';
    }
}
