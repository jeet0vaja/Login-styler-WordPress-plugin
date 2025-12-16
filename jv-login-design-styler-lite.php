<?php
/**
 * Plugin Name: JV Login Design Styler Lite
 * Description: Customize your WordPress login page with logo, background, and color options.
 * Version: 1.0.1
 * Author: Jeet Vaja
 * License: GPLv2 or later
 * Text Domain: jv-login-design-styler-lite
 */

if ( ! defined( 'ABSPATH' ) ) exit;

class JVLDS_Main {

    public function __construct() {

        require_once plugin_dir_path(__FILE__) . 'admin/class-jvlds-admin.php';
        require_once plugin_dir_path(__FILE__) . 'public/class-jvlds-public.php';

        new JVLDS_Admin();
        new JVLDS_Public();
    }
}

new JVLDS_Main();
