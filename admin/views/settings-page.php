<?php
if ( ! defined( 'ABSPATH' ) ) exit;
?>

<div class="jvlds-wrap">

    <h1><?php esc_html_e( 'JV Login Design Styler Lite', 'jv-login-design-styler-lite' ); ?></h1>

    <form method="post" action="options.php">

        <?php
            settings_fields( 'jvlds_settings_group' );

            // Get stored settings
            $jvlds_settings = get_option( 'jvlds_settings', array() );

            // Prefixed + escaped values
            $jvlds_bg_color  = isset( $jvlds_settings['bg_color'] ) ? $jvlds_settings['bg_color'] : '#000000';
            $jvlds_btn_color = isset( $jvlds_settings['btn_color'] ) ? $jvlds_settings['btn_color'] : '#000000';
            $jvlds_logo      = isset( $jvlds_settings['logo'] ) ? $jvlds_settings['logo'] : '';
        ?>

        <table class="form-table">

            <tr>
                <th scope="row">
                    <label for="jvlds_logo"><?php esc_html_e( 'Logo URL', 'jv-login-design-styler-lite' ); ?></label>
                </th>
                <td>
                    <input type="text"
                           id="jvlds_logo"
                           name="jvlds_settings[logo]"
                           value="<?php echo esc_url( $jvlds_logo ); ?>"
                           class="regular-text" />
                </td>
            </tr>

            <tr>
                <th scope="row">
                    <label for="jvlds_bg_color"><?php esc_html_e( 'Background Color', 'jv-login-design-styler-lite' ); ?></label>
                </th>
                <td>
                    <input type="color"
                           id="jvlds_bg_color"
                           name="jvlds_settings[bg_color]"
                           value="<?php echo esc_attr( $jvlds_bg_color ); ?>" />
                </td>
            </tr>

            <tr>
                <th scope="row">
                    <label for="jvlds_btn_color"><?php esc_html_e( 'Button Color', 'jv-login-design-styler-lite' ); ?></label>
                </th>
                <td>
                    <input type="color"
                           id="jvlds_btn_color"
                           name="jvlds_settings[btn_color]"
                           value="<?php echo esc_attr( $jvlds_btn_color ); ?>" />
                </td>
            </tr>

        </table>

        <?php submit_button(); ?>

    </form>

</div>
