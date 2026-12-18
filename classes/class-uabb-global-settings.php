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
		add_filter( 'fl_builder_main_menu', __CLASS__ . '::add_help_menu_items' );
	}

	/**
	 * Add the UABB Global Settings item to the Beaver Builder Tools menu.
	 *
	 * Beaver Builder 2.0 replaced the Tools lightbox with this filterable menu,
	 * so the item must be registered here to be shown. It is limited to users who
	 * can save the global settings, matching Beaver Builder's own Global Settings item.
	 *
	 * @since 1.6.14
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
	 * @since 1.6.14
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
	 * @param  array $js_strings Beaver Builder UI JS strings.
	 * @since 1.0
	 * @return array
	 */
	public static function add_js_string( $js_strings ) {

		$help = self::get_help_links();

		$js_strings['uabbGlobalSettings']    = self::get_global_settings_label();
		$js_strings['uabbKnowledgeBase']     = esc_attr( $help['knowledge_base']['label'] );
		$js_strings['uabbContactSupport']    = esc_attr( $help['contact_support']['label'] );
		$js_strings['uabbKnowledgeBaseUrl']  = $help['knowledge_base']['url'];
		$js_strings['uabbContactSupportUrl'] = $help['contact_support']['url'];

		return $js_strings;
	}

	/**
	 * Add the UABB Knowledge Base and Contact Support links to the Beaver Builder Help menu.
	 *
	 * The Help view only exists when Beaver Builder's help is enabled, so nothing is
	 * added when it is turned off. Beaver Builder prints link labels and URLs unescaped.
	 *
	 * @since 1.6.14
	 * @param array $views Beaver Builder main menu views.
	 * @return array
	 */
	public static function add_help_menu_items( $views ) {

		if ( ! isset( $views['help']['items'] ) || ! is_array( $views['help']['items'] ) ) {
			return $views;
		}

		$help = self::get_help_links();

		$views['help']['items'][45] = array(
			'label' => esc_html( $help['knowledge_base']['label'] ),
			'type'  => 'link',
			'url'   => esc_url( $help['knowledge_base']['url'] ),
		);

		$views['help']['items'][46] = array(
			'label' => esc_html( $help['contact_support']['label'] ),
			'type'  => 'link',
			'url'   => esc_url( $help['contact_support']['url'] ),
		);

		return $views;
	}

	/**
	 * Get the UABB help links, respecting the white-label prefix and branding URLs.
	 *
	 * Labels and URLs are returned unescaped; escape them where they are output.
	 *
	 * @since 1.6.14
	 * @return array{knowledge_base: array{label: string, url: string}, contact_support: array{label: string, url: string}}
	 */
	public static function get_help_links() {

		if ( 'UABB' === UABB_PREFIX ) {
			$kb_label      = __( 'UABB - Knowledge Base', 'uabb' );
			$support_label = __( 'UABB - Contact Support', 'uabb' );
		} else {
			/* translators: %s: plugin name prefix. */
			$kb_label = sprintf( __( '%s - Knowledge Base', 'uabb' ), UABB_PREFIX );
			/* translators: %s: plugin name prefix. */
			$support_label = sprintf( __( '%s - Contact Support', 'uabb' ), UABB_PREFIX );
		}

		$kb_url      = 'https://www.ultimatebeaver.com/docs/';
		$support_url = 'https://www.ultimatebeaver.com/contact/';

		$uabb = BB_Ultimate_Addon_Helper::get_builder_uabb_branding();
		if ( is_array( $uabb ) ) {
			if ( ! empty( $uabb['uabb-knowledge-base-url'] ) ) {
				$kb_url = $uabb['uabb-knowledge-base-url'];
			}
			if ( ! empty( $uabb['uabb-contact-support-url'] ) ) {
				$support_url = $uabb['uabb-contact-support-url'];
			}
		}

		return array(
			'knowledge_base'  => array(
				'label' => $kb_label,
				'url'   => $kb_url,
			),
			'contact_support' => array(
				'label' => $support_label,
				'url'   => $support_url,
			),
		);
	}
}

UABBGlobalSetting::init();
