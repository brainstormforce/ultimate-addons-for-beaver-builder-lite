<?php
/**
 *  Global Styling.
 *
 *  @package Global Styling.
 */

/**
 * This class initializes UABB Global Styling.
 *
 * @class UABBGlobalSetting.
 */
final class UABBGlobalSetting {

	/**
	 * Function that initializes actions for UABB Global Settings.
	 *
	 * @since 1.0
	 * @return void
	 */
	public static function init() {
		add_filter( 'fl_builder_ui_js_strings', __CLASS__ . '::add_js_string' );
		add_filter( 'fl_builder_main_menu', __CLASS__ . '::add_main_menu_item' );
	}

	/**
	 * Add the UABB Global Settings item to the Beaver Builder Tools menu.
	 *
	 * Beaver Builder 2.0 replaced the Tools lightbox with this filterable menu,
	 * so the item must be registered here to be shown. It is limited to users who
	 * can save the global settings, matching Beaver Builder's own Global Settings item.
	 *
	 * @since x.x.x
	 * @param array $views Beaver Builder main menu views.
	 * @return array
	 */
	public static function add_main_menu_item( $views ) {

		if ( ! apply_filters( 'uabb_global_support', true ) || ! current_user_can( 'delete_others_posts' ) ) {
			return $views;
		}

		if ( ! isset( $views['main']['items'] ) || ! is_array( $views['main']['items'] ) ) {
			return $views;
		}

		$views['main']['items'][62] = array(
			'label'     => self::get_global_settings_label(),
			'type'      => 'event',
			'eventName' => 'uabbGlobalSettings',
		);

		return $views;
	}

	/**
	 * Get the UABB Global Settings label, respecting the white-label prefix.
	 *
	 * @since x.x.x
	 * @return string
	 */
	public static function get_global_settings_label() {

		if ( 'UABB' === UABB_PREFIX ) {
			return esc_attr__( 'UABB - Global Settings', 'uabb' );
		}

		return sprintf(
			esc_attr__( '%s - Global Settings', 'uabb' ), // @codingStandardsIgnoreLine.
			UABB_PREFIX
		);
	}

	/**
	 * Function that initializes actions for UABB Global Settings.
	 *
	 * @param  String $js_strings slug.
	 * @since 1.0
	 * @return string
	 */
	public static function add_js_string( $js_strings ) {

		$js_strings['uabbGlobalSettings'] = self::get_global_settings_label();

		if ( 'UABB' === UABB_PREFIX ) {
			$js_strings['uabbKnowledgeBase']  = esc_attr__( 'UABB - Knowledge Base', 'uabb' );
			$js_strings['uabbContactSupport'] = esc_attr__( 'UABB - Contact Support', 'uabb' );
		} else {
			$js_strings['uabbKnowledgeBase'] = sprintf(
				esc_attr__( '%s - Knowledge Base', 'uabb' ), // @codingStandardsIgnoreLine.
				UABB_PREFIX
			);

			$js_strings['uabbContactSupport'] = sprintf(
				esc_attr__( '%s - Contact Support', 'uabb' ), // @codingStandardsIgnoreLine.
				UABB_PREFIX
			); // @codingStandardsIgnoreLine.
		}

		$uabb = BB_Ultimate_Addon_Helper::get_builder_uabb_branding();
		if ( is_array( $uabb ) ) {
			$uabb_knowledge_base_url             = ( array_key_exists( 'uabb-knowledge-base-url', $uabb ) && '' !== $uabb['uabb-knowledge-base-url'] ) ? $uabb['uabb-knowledge-base-url'] : 'https://www.ultimatebeaver.com/docs/';
			$uabb_contact_support_url            = ( array_key_exists( 'uabb-contact-support-url', $uabb ) && '' !== $uabb['uabb-contact-support-url'] ) ? $uabb['uabb-contact-support-url'] : 'https://www.ultimatebeaver.com/contact/';
			$js_strings['uabbKnowledgeBaseUrl']  = $uabb_knowledge_base_url;
			$js_strings['uabbContactSupportUrl'] = $uabb_contact_support_url;
		} else {
			$js_strings['uabbKnowledgeBaseUrl']  = 'https://www.ultimatebeaver.com/docs/';
			$js_strings['uabbContactSupportUrl'] = 'https://www.ultimatebeaver.com/contact/';
		}
		return $js_strings;
	}
}

UABBGlobalSetting::init();
