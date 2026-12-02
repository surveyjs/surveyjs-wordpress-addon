<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class SurveyJS_Addon_Settings {

    const OPTION = 'surveyjs_addon_settings';
    const SECTION = 'sjs-addon-section';

    public static function init() {
        add_action( 'surveyjs_register_settings', array( __CLASS__, 'register' ), 10, 2 );
    }

    public static function defaults() {
        return array(
            'creator'        => true,
            'creator_preset' => SurveyJS_Addon_Creator::PRESET_ADVANCED,
            'admin_theme'    => 'auto',
            'admin_style'    => true,
        );
    }

    public static function all() {
        $settings = get_option( self::OPTION, array() );
        return array_intersect_key( array_merge( self::defaults(), is_array( $settings ) ? $settings : array() ), self::defaults() );
    }

    public static function feature( $name ) {
        return (bool) self::all()[ $name ];
    }

    public static function update( $values ) {
        return update_option( self::OPTION, array_merge( self::all(), $values ) );
    }

    public static function register( $page, $option_group ) {
        register_setting( $option_group, self::OPTION, array(
            'type'              => 'array',
            'sanitize_callback' => array( __CLASS__, 'sanitize' ),
            'default'           => self::defaults(),
        ) );
        add_settings_section( self::SECTION, esc_html__( 'SurveyJS Forms Add-on', 'surveyjs-forms-addon' ), null, $page );
        add_settings_field( 'surveyjs_addon_creator', esc_html__( 'Form editor', 'surveyjs-forms-addon' ), array( __CLASS__, 'render_creator' ), $page, self::SECTION );
        add_settings_field( 'surveyjs_addon_creator_preset', esc_html__( 'Survey Creator preset', 'surveyjs-forms-addon' ), array( __CLASS__, 'render_creator_preset' ), $page, self::SECTION );
    }

    public static function sanitize( $input ) {
        $input = is_array( $input ) ? $input : array();
        $sanitized = self::all();
        $sanitized['creator'] = ! empty( $input['creator'] );
        $sanitized['admin_style'] = ! empty( $input['admin_style'] );
        if ( isset( $input['creator_preset'] ) && in_array( $input['creator_preset'], SurveyJS_Addon_Creator::PRESETS, true ) ) {
            $sanitized['creator_preset'] = $input['creator_preset'];
        }
        if ( isset( $input['admin_theme'] ) && in_array( $input['admin_theme'], SurveyJS_Addon_Admin_Theme::MODES, true ) ) {
            $sanitized['admin_theme'] = $input['admin_theme'];
        }
        return $sanitized;
    }

    public static function render_creator() {
        printf(
            '<label><input type="checkbox" name="%1$s[creator]" value="1" %2$s /> %3$s</label><p class="description">%4$s</p>',
            esc_attr( self::OPTION ),
            checked( self::feature( 'creator' ), true, false ),
            esc_html__( 'Edit forms in Survey Creator', 'surveyjs-forms-addon' ),
            esc_html__( 'Turn off to edit forms the classic way, as in the free version: the Config tab (JSON editor) comes back instead of Survey Creator. Your forms stay as they are, and you can turn Creator on again at any time.', 'surveyjs-forms-addon' )
        );
    }

    public static function creator_preset() {
        $preset = (string) self::all()['creator_preset'];
        return in_array( $preset, SurveyJS_Addon_Creator::PRESETS, true ) ? $preset : SurveyJS_Addon_Creator::PRESET_ADVANCED;
    }

    public static function render_creator_preset() {
        $presets = array(
            SurveyJS_Addon_Creator::PRESET_BASIC    => array(
                __( 'Basic', 'surveyjs-forms-addon' ),
                __( 'For simple forms: the most used question types, the Designer and Preview tabs, and only the main settings of each question.', 'surveyjs-forms-addon' ),
            ),
            SurveyJS_Addon_Creator::PRESET_ADVANCED => array(
                __( 'Advanced', 'surveyjs-forms-addon' ),
                __( 'All question types and settings, plus the Logic, JSON Editor and Translations tabs.', 'surveyjs-forms-addon' ),
            ),
        );
        echo '<fieldset><legend class="screen-reader-text">' . esc_html__( 'Survey Creator preset', 'surveyjs-forms-addon' ) . '</legend>';
        foreach ( $presets as $value => $preset ) {
            printf(
                '<label><input type="radio" name="%1$s[creator_preset]" value="%2$s" %3$s /> <strong>%4$s</strong>: %5$s</label><br />',
                esc_attr( self::OPTION ),
                esc_attr( $value ),
                checked( self::creator_preset(), $value, false ),
                esc_html( $preset[0] ),
                esc_html( $preset[1] )
            );
        }
        echo '</fieldset><p class="description">' . esc_html__( 'Changes only which tools Survey Creator shows. Your forms stay as they are: settings that Basic hides keep working on the site, and you can switch at any time.', 'surveyjs-forms-addon' ) . '</p>';
    }
}
