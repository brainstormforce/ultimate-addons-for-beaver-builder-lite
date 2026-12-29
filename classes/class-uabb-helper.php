<?php
/**
 * Custom modules
 *
 * @package UABB Helper
 */

if ( ! class_exists( 'BB_Ultimate_Addon_Helper' ) ) {
	/**
	 * This class initializes BB Ultiamte Addon Helper
	 *
	 * @class BB_Ultimate_Addon_Helper
	 */
	class BB_Ultimate_Addon_Helper {

		/**
		 * Holds any category strings of modules.
		 *
		 * @since 1.0
		 * @var $basic_modules Category Strings
		 */
		public static $basic_modules = '';

		/**
		 * Constructor function that initializes required actions and hooks
		 *
		 * @since 1.0
		 */
		public function __construct() {

			$this->set_constants();
		}

		/**
		 * Function that set constants for UABB
		 *
		 * @since 1.0
		 * @return void
		 */
		public function set_constants() {
			$branding            = BB_Ultimate_Addon_Helper::get_builder_uabb_branding();
			self::$basic_modules ='Basic';
			$branding_name       = 'UABB';
			$branding_modules    ='UABB Modules';

			// Branding - %s.
			if ( is_array( $branding ) && array_key_exists( 'uabb-plugin-short-name', $branding ) && '' !== $branding['uabb-plugin-short-name'] ) {
				$branding_name = $branding['uabb-plugin-short-name'];
			}

			// Branding - %s Modules.
			if ( 'UABB' !== $branding_name ) {
				$branding_modules = sprintf('%s Modules', $branding_name ); // @codingStandardsIgnoreLine.
			}

			define( 'UABB_PREFIX', $branding_name );
			define( 'UABB_CAT', $branding_modules );
		}

		/**
		 * Function that renders BB's modules category
		 *
		 * @since 1.0
		 * @param array $cat gets the BB's UI ControlPanel Category.
		 * @return array|string
		 */
		public static function module_cat( $cat ) {
			// Defining the constant.
			if ( ! defined( 'UABB_CAT' ) ) {
				define( 'UABB_CAT', '' );
			}
			return class_exists( 'FLBuilderUIContentPanel' ) ? $cat : UABB_CAT;
		}

		/**
		 * Function that renders builder UABB
		 *
		 * @since 1.0
		 * @return mixed
		 */
		public static function get_builder_uabb() {
			$uabb = UABB_Init::$uabb_options['fl_builder_uabb'];

			$defaults = array(
				'load_panels'         => 1,
				'uabb-live-preview'   => 1,
				'load_templates'      => 1,
				'uabb-google-map-api' => '',
				'uabb-colorpicker'    => 1,
				'uabb-row-separator'  => 1,
			);

			// if empty add all defaults.
			if ( empty( $uabb ) ) {
				$uabb = $defaults;
			} else {

				// add new key.
				foreach ( $defaults as $key => $value ) {
					if ( is_array( $uabb ) && ! array_key_exists( $key, $uabb ) ) {
						$uabb[ $key ] = $value;
					} else {
						$uabb = wp_parse_args( $uabb, $defaults );
					}
				}
			}

			return apply_filters( 'uabb_get_builder_uabb', $uabb );
		}

		/**
		 * Function that renders extensions for the UABB
		 *
		 * @since 1.0
		 * @param string $request_key gets the request key's value.
		 * @return mixed
		 */
		public static function get_builder_uabb_branding( $request_key = '' ) {
			$uabb = UABB_Init::$uabb_options['fl_builder_uabb_branding'];

			$defaults = array(
				'uabb-enable-template-cloud' => 1,
			);

			// if empty add all defaults.
			if ( empty( $uabb ) ) {
				$uabb = $defaults;
			} else {

				// add new key.
				foreach ( $defaults as $key => $value ) {
					if ( is_array( $uabb ) && ! array_key_exists( $key, $uabb ) ) {
						$uabb[ $key ] = $value;
					} else {
						$uabb = wp_parse_args( $uabb, $defaults );
					}
				}
			}

			$uabb = apply_filters( 'uabb_get_builder_uabb_branding', $uabb );

			/**
			 * Return specific requested branding value
			 */
			if ( ! empty( $request_key ) ) {
				if ( is_array( $uabb ) ) {
					$uabb = ( array_key_exists( $request_key, $uabb ) ) ? $uabb[ $request_key ] : '';
				}
			}

			return $uabb;
		}

		/**
		 * Function that renders all the UABB modules
		 *
		 * @since 1.0
		 * @return array
		 */
		public static function get_all_modules() {
			$modules_array = array(
				'spacer-gap'       => 'Spacer / Gap',
				'ribbon'           => 'Ribbon',
				'image-separator'  => 'Image Separator',
				'uabb-separator'   => 'Simple Separator',
				'info-table'       => 'Info Table',
				'info-list'        => 'Info List',
				'slide-box'        => 'Slide Box',
				'flip-box'         => 'Flip Box',
				'image-icon'       => 'Image / Icon',
				'uabb-button'      => 'Button',
				'uabb-heading'     => 'Heading',
				'advanced-icon'    => 'Advanced Icons',
				'uabb-star-rating' => 'Star Rating',
			);

			return $modules_array;
		}

		/**
		 * Function that renders premium modules
		 *
		 * @since 1.0
		 * @return array
		 */
		public static function get_premium_modules() {
			$premium_modules_array = array(

				'advanced-accordion'       => array(
					'label'     => 'Advanced Accordion',
					'demo_url'  => 'https://www.ultimatebeaver.com/modules/advanced-accordion/',
					'class'     => 'uabb-premium-flyout-green',
					'tag_title' => 'Updated',
				),
				'advanced-icon'            => array(
					'label'     => 'Advanced Icons',
					'demo_url'  => 'https://www.ultimatebeaver.com/modules/advanced-icon/',
					'class'     => '',
					'tag_title' => '',
				),
				'uabb-advanced-menu'       => array(
					'label'     => 'Advanced Menu',
					'demo_url'  => 'https://www.ultimatebeaver.com/modules/advanced-menu/',
					'class'     => 'uabb-premium-flyout-purple',
					'tag_title' => 'Popular',
				),
				'blog-posts'               => array(
					'label'     => 'Advanced Posts',
					'demo_url'  => 'https://www.ultimatebeaver.com/modules/advanced-posts/',
					'class'     => 'uabb-premium-flyout-purple',
					'tag_title' => 'Popular',
				),
				'advanced-separator'       => array(
					'label'     => 'Advanced Separator',
					'demo_url'  => 'https://www.ultimatebeaver.com/modules/advanced-separator/',
					'class'     => '',
					'tag_title' => '',
				),
				'advanced-tabs'            => array(
					'label'     => 'Advanced Tabs',
					'demo_url'  => 'https://www.ultimatebeaver.com/modules/advanced-tabs/',
					'class'     => 'uabb-premium-flyout-green',
					'tag_title' => 'Updated',
				),
				'uabb-beforeafterslider'   => array(
					'label'     => 'Before After Slider',
					'demo_url'  => 'https://www.ultimatebeaver.com/modules/before-after-slider/',
					'class'     => '',
					'tag_title' => '',
				),
				'uabb-business-hours'      => array(
					'label'     => 'Business Hours',
					'demo_url'  => 'https://www.ultimatebeaver.com/modules/business-reviews/',
					'class'     => '',
					'tag_title' => '',
				),
				'uabb-business-reviews'    => array(
					'label'     => 'Business Reviews',
					'demo_url'  => 'https://www.ultimatebeaver.com/modules/business-hours/',
					'class'     => '',
					'tag_title' => '',
				),
				'uabb-caldera-form-styler' => array(
					'label'     => 'Caldera Forms Styler',
					'demo_url'  => 'https://www.ultimatebeaver.com/modules/caldera-forms-styler/',
					'class'     => 'uabb-premium-flyout-green',
					'tag_title' => 'New',
				),
				'uabb-call-to-action'      => array(
					'label'     => 'Call To Action',
					'demo_url'  => 'https://www.ultimatebeaver.com/modules/call-to-action/',
					'class'     => '',
					'tag_title' => '',
				),
				'uabb-col-gradient'        => array(
					'label'     => 'Column Gradient',
					'demo_url'  => 'https://www.ultimatebeaver.com/modules/row-column-gradient/',
					'class'     => '',
					'tag_title' => '',
				),
				'uabb-col-shadow'          => array(
					'label'     => 'Column Shadow',
					'demo_url'  => 'https://www.ultimatebeaver.com/modules/column-shadow/',
					'class'     => '',
					'tag_title' => '',
				),
				'uabb-col-particle'        => array(
					'label'     => 'Column Particle Backgrounds',
					'demo_url'  => 'https://www.ultimatebeaver.com/modules/particle-backgrounds/',
					'class'     => 'uabb-premium-flyout-purple',
					'tag_title' => 'Popular',
				),
				'uabb-content-toggle'      => array(
					'label'     => 'Content Toggle',
					'demo_url'  => 'https://www.ultimatebeaver.com/modules/content-toggle/',
					'class'     => '',
					'tag_title' => '',
				),
				'uabb-contact-form7'       => array(
					'label'     => 'CF7 Styler',
					'demo_url'  => 'https://www.ultimatebeaver.com/modules/contact-form7-styler/',
					'class'     => '',
					'tag_title' => '',
				),
				'uabb-contact-form'        => array(
					'label'     => 'Contact Form',
					'demo_url'  => 'https://www.ultimatebeaver.com/modules/contact-form/',
					'class'     => '',
					'tag_title' => '',
				),
				'uabb-countdown'           => array(
					'label'     => 'Countdown',
					'demo_url'  => '',
					'class'     => '',
					'tag_title' => '',
				),
				'uabb-numbers'             => array(
					'label'     => 'Counter',
					'demo_url'  => 'https://www.ultimatebeaver.com/modules/counter/',
					'class'     => '',
					'tag_title' => '',
				),
				'creative-link'            => array(
					'label'     => 'Creative Link',
					'demo_url'  => 'https://www.ultimatebeaver.com/modules/creative-link/',
					'class'     => '',
					'tag_title' => '',
				),
				'dual-button'              => array(
					'label'     => 'Dual Button',
					'demo_url'  => 'https://www.ultimatebeaver.com/modules/dual-button/',
					'class'     => '',
					'tag_title' => '',
				),
				'dual-color-heading'       => array(
					'label'     => 'Dual Color Heading',
					'demo_url'  => 'https://www.ultimatebeaver.com/modules/dual-color-heading/',
					'class'     => '',
					'tag_title' => '',
				),
				'fancy-text'               => array(
					'label'     => 'Fancy Text',
					'demo_url'  => 'https://www.ultimatebeaver.com/modules/fancy-text/',
					'class'     => 'uabb-premium-flyout-purple',
					'tag_title' => 'Popular',
				),
				'uabb-faq'                 => array(
					'label'     => 'FAQ',
					'demo_url'  => 'https://www.ultimatebeaver.com/modules/faq/',
					'class'     => 'uabb-premium-flyout-green',
					'tag_title' => 'New & Unique',
				),
				'google-map'               => array(
					'label'     => 'Google Map',
					'demo_url'  => 'https://www.ultimatebeaver.com/modules/google-map/',
					'class'     => '',
					'tag_title' => '',
				),
				'uabb-gravity-form'        => array(
					'label'     => 'Gravity Forms Styler',
					'demo_url'  => 'https://www.ultimatebeaver.com/modules/gravity-forms/',
					'class'     => '',
					'tag_title' => '',
				),
				'uabb-heading'             => array(
					'label'     => 'Heading',
					'demo_url'  => 'https://www.ultimatebeaver.com/modules/heading/',
					'class'     => '',
					'tag_title' => '',
				),
				'uabb-hotspot'             => array(
					'label'     => 'Hotspot',
					'demo_url'  => 'https://www.ultimatebeaver.com/modules/hotspot/',
					'class'     => 'uabb-premium-flyout-purple',
					'tag_title' => 'Popular',
				),
				'uabb-how-to'              => array(
					'label'     => 'How To Schema',
					'demo_url'  => 'https://www.ultimatebeaver.com/modules/how-to-schema/',
					'class'     => 'uabb-premium-flyout-green',
					'tag_title' => 'New & Unique',
				),
				'uabb-image-carousel'      => array(
					'label'     => 'Image Carousel',
					'demo_url'  => 'https://www.ultimatebeaver.com/modules/image-carousel/',
					'class'     => 'uabb-premium-flyout-green',
					'tag_title' => 'Updated',
				),
				'info-banner'              => array(
					'label'     => 'Info Banner',
					'demo_url'  => 'https://www.ultimatebeaver.com/modules/info-banner/',
					'class'     => '',
					'tag_title' => '',
				),
				'info-box'                 => array(
					'label'     => 'Info Box',
					'demo_url'  => 'https://www.ultimatebeaver.com/modules/info-box/',
					'class'     => 'uabb-premium-flyout-purple',
					'tag_title' => 'Popular',
				),
				'info-circle'              => array(
					'label'     => 'Info Circle',
					'demo_url'  => 'https://www.ultimatebeaver.com/modules/info-circle/',
					'class'     => 'uabb-premium-flyout-red',
					'tag_title' => 'Unique',
				),
				'ihover'                   => array(
					'label'     => 'iHover',
					'demo_url'  => 'https://www.ultimatebeaver.com/modules/ihover/',
					'class'     => '',
					'tag_title' => '',
				),
				'interactive-banner-1'     => array(
					'label'     => 'Interactive Banner 1',
					'demo_url'  => 'https://www.ultimatebeaver.com/modules/interactive-banner/',
					'class'     => '',
					'tag_title' => '',
				),
				'interactive-banner-2'     => array(
					'label'     => 'Interactive Banner 2',
					'demo_url'  => 'https://www.ultimatebeaver.com/modules/interactive-banner-2/',
					'class'     => '',
					'tag_title' => '',
				),
				'list-icon'                => array(
					'label'     => 'List Icon',
					'demo_url'  => 'https://www.ultimatebeaver.com/modules/list-icon/',
					'class'     => '',
					'tag_title' => '',
				),
				'uabb-login-form'          => array(
					'label'     => 'Login Form',
					'demo_url'  => 'https://www.ultimatebeaver.com/modules/login-form/',
					'class'     => 'uabb-premium-flyout-green',
					'tag_title' => 'New',
				),
				'mailchimp-subscribe-form' => array(
					'label'     => 'Subscription Form',
					'demo_url'  => 'https://www.ultimatebeaver.com/modules/mailchimp-subscribe-form/',
					'class'     => '',
					'tag_title' => '',
				),
				'uabb-marketing-button'    => array(
					'label'     => 'Marketing Button',
					'demo_url'  => 'https://www.ultimatebeaver.com/modules/marketing-button/',
					'class'     => '',
					'tag_title' => '',
				),
				'modal-popup'              => array(
					'label'     => 'Modal Popup',
					'demo_url'  => 'https://www.ultimatebeaver.com/modules/modal-popup/',
					'class'     => '',
					'tag_title' => '',
				),
				'uabb-off-canvas'          => array(
					'label'     => 'Off Canvas',
					'demo_url'  => 'https://www.ultimatebeaver.com/modules/off-canvas/',
					'class'     => '',
					'tag_title' => '',
				),
				'uabb-photo'               => array(
					'label'     => 'Photo',
					'demo_url'  => 'https://www.ultimatebeaver.com/modules/photo/',
					'class'     => '',
					'tag_title' => '',
				),
				'photo-gallery'            => array(
					'label'     => 'Photo Gallery',
					'demo_url'  => 'https://www.ultimatebeaver.com/modules/photo-gallery/',
					'class'     => '',
					'tag_title' => '',
				),
				'pricing-box'              => array(
					'label'     => 'Price Box',
					'demo_url'  => 'https://www.ultimatebeaver.com/modules/price-box/',
					'class'     => '',
					'tag_title' => '',
				),
				'uabb-price-list'          => array(
					'label'     => 'Price List',
					'demo_url'  => 'https://www.ultimatebeaver.com/modules/price-list/',
					'class'     => '',
					'tag_title' => '',
				),
				'progress-bar'             => array(
					'label'     => 'Progress Bar',
					'demo_url'  => 'https://www.ultimatebeaver.com/modules/progress-bar/',
					'class'     => '',
					'tag_title' => '',
				),
				'uabb-retina-image'        => array(
					'label'     => 'Retina Image',
					'demo_url'  => 'https://www.ultimatebeaver.com/modules/retina-image/',
					'class'     => 'uabb-premium-flyout-red',
					'tag_title' => 'Unique',
				),
				'uabb-row-particle'        => array(
					'label'     => 'Row Particle Background',
					'demo_url'  => 'https://www.ultimatebeaver.com/modules/row-separators/',
					'class'     => 'uabb-premium-flyout-purple',
					'tag_title' => 'Popular',
				),
				'row-separator'            => array(
					'label'     => 'Row Separator',
					'demo_url'  => 'https://www.ultimatebeaver.com/modules/row-separators/',
					'class'     => '',
					'tag_title' => '',
				),
				'uabb-row-gradient'        => array(
					'label'     => 'Row Gradient',
					'demo_url'  => 'https://www.ultimatebeaver.com/modules/row-column-gradient/',
					'class'     => '',
					'tag_title' => '',
				),
				'uabb-social-share'        => array(
					'label'     => 'Social Share',
					'demo_url'  => 'https://www.ultimatebeaver.com/modules/social-share/',
					'class'     => '',
					'tag_title' => '',
				),
				'uabb-table'               => array(
					'label'     => 'Table',
					'demo_url'  => 'https://www.ultimatebeaver.com/modules/table/',
					'class'     => '',
					'tag_title' => '',
				),
				'uabb-table-of-contents'   => array(
					'label'     => 'Table of Contents',
					'demo_url'  => 'https://www.ultimatebeaver.com/modules/table-of-contents/',
					'class'     => 'uabb-premium-flyout-green',
					'tag_title' => 'New',
				),
				'team'                     => array(
					'label'     => 'Team',
					'demo_url'  => 'https://www.ultimatebeaver.com/modules/team/',
					'class'     => '',
					'tag_title' => '',
				),
				'adv-testimonials'         => array(
					'label'     => 'Testimonials',
					'demo_url'  => 'https://www.ultimatebeaver.com/modules/testimonials/',
					'class'     => '',
					'tag_title' => '',
				),
				'uabb-registration-form'   => array(
					'label'     => 'User Registration Form',
					'demo_url'  => 'https://www.ultimatebeaver.com/modules/user-registration-form/',
					'class'     => 'uabb-premium-flyout-green',
					'tag_title' => 'New',
				),
				'uabb-video'               => array(
					'label'     => 'Video',
					'demo_url'  => 'https://www.ultimatebeaver.com/modules/video/',
					'class'     => 'uabb-premium-flyout-purple',
					'tag_title' => 'Popular',
				),
				'uabb-video-gallery'       => array(
					'label'     => 'Video Gallery',
					'demo_url'  => 'https://www.ultimatebeaver.com/modules/video-gallery/',
					'class'     => '',
					'tag_title' => '',
				),
				'uabb-woo-add-to-cart'     => array(
					'label'     => 'Woo Add to Cart',
					'demo_url'  => 'https://www.ultimatebeaver.com/modules/woo-add-to-cart/',
					'class'     => '',
					'tag_title' => '',
				),
				'uabb-woo-categories'      => array(
					'label'     => 'Woo Categories',
					'demo_url'  => 'https://www.ultimatebeaver.com/modules/woo-categories/',
					'class'     => '',
					'tag_title' => '',
				),
				'uabb-woo-products'        => array(
					'label'     => 'Woo Products',
					'demo_url'  => 'https://www.ultimatebeaver.com/modules/woo-products/',
					'class'     => 'uabb-premium-flyout-green',
					'tag_title' => 'Updated',
				),
				'uabb-wp-forms-styler'     => array(
					'label'     => 'WPForms Styler',
					'demo_url'  => 'https://www.ultimatebeaver.com/modules/wpforms-styler/',
					'class'     => '',
					'tag_title' => '',
				),
			);

			return $premium_modules_array;
		}

		/**
		 * Function that renders UABB's modules
		 *
		 * @since 1.0
		 * @return mixed|void
		 */
		public static function get_builder_uabb_modules() {
			$uabb           = UABB_Init::$uabb_options['fl_builder_uabb_modules'];
			$all_modules    = self::get_all_modules();
			$is_all_modules = true;

			// if empty add all defaults.
			if ( empty( $uabb ) ) {
				$uabb        = self::get_all_modules();
				$uabb['all'] = 'all';
			} else {
				if ( ! isset( $uabb['unset_all'] ) ) {
					// add new key.
					foreach ( $all_modules as $key => $value ) {
						if ( is_array( $uabb ) && ! array_key_exists( $key, $uabb ) ) {
							$uabb[ $key ] = $key;
						}
					}
				}
			}

			if ( false === $is_all_modules && isset( $uabb['all'] ) ) {
				unset( $uabb['all'] );
			}

			$uabb['image-icon']     = 'image-icon';
			$uabb['uabb-separator'] = 'uabb-separator';
			$uabb['uabb-button']    = 'uabb-button';

			return apply_filters( 'uabb_get_builder_uabb_modules', $uabb );
		}

		/**
		 *  Template status
		 *
		 *  Return the status of pages, sections, presets or all templates. Default: all
		 *
		 *  @param string $templates_type gets the templates type.
		 *  @return boolean
		 */
		public static function is_templates_exist( $templates_type = 'all' ) {

			$templates       = get_site_option( '_uabb_cloud_templats', false );
			$exist_templates = array(
				'page-templates' => 0,
				'sections'       => 0,
				'presets'        => 0,
			);

			if ( is_array( $templates ) && count( $templates ) > 0 ) {
				foreach ( $templates as $type => $type_templates ) {

					if ( $type_templates ) {
						foreach ( $type_templates as $template_id => $template_data ) {

							/**
							 *  Check [status] & [dat_url_local] exist
							 */
							if ( isset( $template_data['status'] ) && true === $template_data['status'] &&
								isset( $template_data['dat_url_local'] ) && ! empty( $template_data['dat_url_local'] ) ) {
								if ( is_array( $exist_templates[ $type ] ) ) {
									$exist_templates[ $type ] = ( count( $exist_templates[ $type ] ) + 1 );
								}
							}
						}
					}
				}
			}

			switch ( $templates_type ) {
				case 'page-templates':
					$_templates_exist = ( $exist_templates['page-templates'] >= 1 ) ? true : false;
					break;

				case 'sections':
					$_templates_exist = ( $exist_templates['sections'] >= 1 ) ? true : false;
					break;

				case 'presets':
					$_templates_exist = ( $exist_templates['presets'] >= 1 ) ? true : false;
					break;

				case 'all':
				default:
					$_templates_exist = ( $exist_templates['page-templates'] >= 1 || $exist_templates['sections'] >= 1 || $exist_templates['presets'] >= 1 ) ? true : false;
					break;
			}

			return $_templates_exist;
		}

		/**
		 *  Get link rel attribute
		 *
		 *  @since 1.0
		 *  @param string $target gets an string for the link.
		 *  @param int    $is_nofollow gets an string for is no follow.
		 *  @param int    $should_echo gets an string for echo. Renaming the variable to $should_echo to avoid conflict with the built-in $echo parameter.
		 *  @return string
		 */
		public static function get_link_rel( $target, $is_nofollow = 0, $should_echo = 0 ) {

			$attr = '';
			if ( '_blank' === $target ) {
				$attr .= 'noopener';
			}

			if ( 1 === $is_nofollow || 'yes' === $is_nofollow ) {
				$attr .= ' nofollow';
			}

			if ( '' === $attr ) {
				return '';
			}

			$attr = trim( $attr );
			if ( ! $should_echo ) {
				return 'rel="' . $attr . '"';
			}
			echo 'rel="' . esc_attr( $attr ) . '"';
		}

		/**
		 * Resolve an image URL to a readable image file inside this WordPress install.
		 *
		 * Only http(s) URLs under one of the site's own URL roots (uploads, content
		 * directory, site URL) are mapped. The resolved path must stay inside the
		 * matching directory after realpath() and must carry an image extension, so
		 * user-supplied URLs cannot reach file://, php:// or paths outside the install.
		 *
		 * @since 1.6.15
		 * @param mixed $url Image URL.
		 * @return string Absolute file path, or an empty string when the URL is not a local image.
		 */
		public static function get_local_image_path( $url ) {
			if ( ! is_string( $url ) || ! self::is_http_url( $url ) ) {
				return '';
			}

			// A null byte (e.g. %00) makes realpath() throw a fatal error on PHP 8, so reject it outright.
			if ( false !== strpos( rawurldecode( $url ), "\0" ) ) {
				return '';
			}

			$path    = strtok( self::strip_url_scheme( $url ), '?#' );
			$uploads = wp_get_upload_dir();
			$roots   = array(
				array( $uploads['baseurl'], $uploads['basedir'] ),
				array( content_url(), WP_CONTENT_DIR ),
				array( site_url(), ABSPATH ),
			);

			foreach ( $roots as $root ) {
				$base_url = trailingslashit( self::strip_url_scheme( (string) $root[0] ) );
				$base_dir = realpath( (string) $root[1] );

				if ( false === $base_dir || 0 !== stripos( (string) $path, $base_url ) ) {
					continue;
				}

				$file = realpath( trailingslashit( $base_dir ) . rawurldecode( substr( (string) $path, strlen( $base_url ) ) ) );

				if ( false === $file || ! is_file( $file ) ) {
					continue;
				}

				$in_root  = 0 === strpos( wp_normalize_path( $file ), trailingslashit( wp_normalize_path( $base_dir ) ) );
				$is_image = (bool) preg_match( '/\.(jpe?g|jpe|png|gif|webp|bmp|avif)$/i', $file );

				if ( ! $in_root || ! $is_image ) {
					continue;
				}

				// Files in web-protected folders (e.g. WooCommerce downloads) are never used.
				return self::is_in_protected_dir( $file, $base_dir ) ? '' : $file;
			}

			return '';
		}

		/**
		 * Check whether a file sits in a folder that the web server is told to deny.
		 *
		 * Walks from the file's folder up to $base_dir looking for an .htaccess with a
		 * top-level "deny from all" or "Require all denied" rule, as written by plugins
		 * that protect private uploads (WooCommerce, Easy Digital Downloads and others).
		 * Rules inside <Files> or <FilesMatch> blocks only cover specific files, so they
		 * are ignored. A file in such a folder is treated as off-limits: it is not read
		 * from disk, and local URLs are never fetched over HTTP, so it is never cropped.
		 *
		 * @since 1.6.15
		 * @param string $file     Absolute, realpath()-resolved file path.
		 * @param string $base_dir Absolute root folder the file was resolved under.
		 * @return bool
		 */
		private static function is_in_protected_dir( $file, $base_dir ) {
			$root = untrailingslashit( wp_normalize_path( $base_dir ) );
			$dir  = wp_normalize_path( dirname( $file ) );

			while ( 0 === strpos( trailingslashit( $dir ), trailingslashit( $root ) ) ) {
				$htaccess = $dir . '/.htaccess';
				$contents = is_file( $htaccess ) && is_readable( $htaccess ) ? file_get_contents( $htaccess ) : false; //phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents

				if ( is_string( $contents ) && self::htaccess_denies_all( $contents ) ) {
					return true;
				}

				if ( $dir === $root ) {
					break;
				}

				$dir = wp_normalize_path( dirname( $dir ) );
			}

			return false;
		}

		/**
		 * Check whether .htaccess contents deny all access at the top level.
		 *
		 * @since 1.6.15
		 * @param string $contents .htaccess file contents.
		 * @return bool
		 */
		private static function htaccess_denies_all( $contents ) {
			$depth = 0;
			$lines = preg_split( '/\R/', strtolower( $contents ) );

			foreach ( (array) $lines as $line ) {
				$line = trim( (string) $line );

				if ( 0 === strpos( $line, '<files' ) ) {
					++$depth;
				} elseif ( 0 === strpos( $line, '</files' ) ) {
					$depth = max( 0, $depth - 1 );
				} elseif ( 0 === $depth && preg_match( '/^(deny\s+from\s+all|require\s+all\s+denied)\b/', $line ) ) {
					return true;
				}
			}

			return false;
		}

		/**
		 * Download a remote image to a temporary file using the WordPress safe HTTP API.
		 *
		 * The request goes through wp_safe_remote_get(), which only allows http(s),
		 * rejects private, loopback and link-local hosts and re-validates every redirect, which keeps user-supplied
		 * photo URLs from being used for server-side request forgery. Same-site URLs are
		 * never fetched: a local image is read from disk by get_local_image_path() or not
		 * used at all, so the server never makes an HTTP request to itself. The caller
		 * must delete the returned file with wp_delete_file() once it is done with it.
		 *
		 * @since 1.6.15
		 * @param mixed $url Remote image URL.
		 * @return string Temporary file path, or an empty string on failure or when the file is not a complete image.
		 */
		public static function download_remote_image( $url ) {
			if ( ! is_string( $url ) || ! self::is_http_url( $url ) || self::is_local_url( $url ) ) {
				return '';
			}

			if ( ! function_exists( 'wp_tempnam' ) ) {
				require_once ABSPATH . 'wp-admin/includes/file.php';
			}

			$tmp_file = wp_tempnam( 'uabb-image' );

			if ( ! $tmp_file ) {
				return '';
			}

			/**
			 * Filters the maximum size, in bytes, of a remote image the modules will download.
			 * A remote image larger than this is skipped (never truncated and used).
			 *
			 * @since 1.6.15
			 * @param int $max_bytes Maximum remote image size in bytes. Default 5 MB.
			 */
			$max_bytes = (int) apply_filters( 'uabb_remote_image_max_bytes', 5 * MB_IN_BYTES );

			// Allow one byte past the cap so a response that reaches it can be detected as truncated.
			$response = wp_safe_remote_get(
				trim( $url ),
				array(
					'timeout'             => 10,
					'stream'              => true,
					'filename'            => $tmp_file,
					'limit_response_size' => $max_bytes + 1,
				)
			);

			$too_large = is_file( $tmp_file ) && filesize( $tmp_file ) > $max_bytes;

			if ( is_wp_error( $response ) || 200 !== wp_remote_retrieve_response_code( $response ) || $too_large || ! self::get_file_image_size( $tmp_file ) ) {
				wp_delete_file( $tmp_file );
				return '';
			}

			return $tmp_file;
		}

		/**
		 * Get the width and height of an image given by URL, without SSRF exposure.
		 *
		 * Local images are read from disk via get_local_image_path(); genuinely remote
		 * images are fetched through download_remote_image().
		 *
		 * @since 1.6.15
		 * @param mixed $url Image URL.
		 * @return array<int, int> Array of width and height, or an empty array when unavailable.
		 */
		public static function get_image_size( $url ) {
			$file = self::get_local_image_path( $url );

			if ( '' !== $file ) {
				return self::get_file_image_size( $file );
			}

			$tmp_file = self::download_remote_image( $url );

			if ( '' === $tmp_file ) {
				return array();
			}

			$size = self::get_file_image_size( $tmp_file );
			wp_delete_file( $tmp_file );

			return $size;
		}

		/**
		 * Read the dimensions of an image file that is already on disk.
		 *
		 * @since 1.6.15
		 * @param string $file Absolute file path.
		 * @return array<int, int> Array of width and height, or an empty array when the file is not an image.
		 */
		private static function get_file_image_size( $file ) {
			if ( ! is_file( $file ) || 0 === (int) filesize( $file ) ) {
				return array();
			}

			$size = function_exists( 'wp_getimagesize' ) ? wp_getimagesize( $file ) : @getimagesize( $file ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged

			if ( ! is_array( $size ) || empty( $size[0] ) || empty( $size[1] ) ) {
				return array();
			}

			return array( (int) $size[0], (int) $size[1] );
		}

		/**
		 * Remove the scheme from a URL so http and https variants compare equal.
		 *
		 * @since 1.6.15
		 * @param string $url URL, e.g. https://example.com/a.png.
		 * @return string Scheme-relative URL, e.g. //example.com/a.png.
		 */
		private static function strip_url_scheme( $url ) {
			$url = trim( $url );
			$pos = strpos( $url, '//' );

			return false === $pos ? $url : substr( $url, $pos );
		}

		/**
		 * Check whether a URL points at this same site.
		 *
		 * Relative URLs, and absolute URLs whose host matches the site, content or home
		 * host, are local. Local images are resolved from disk, never fetched over HTTP,
		 * so the server never issues a request to itself (and a local file such as an SVG
		 * that does not resolve on disk does not trigger a download on every page view).
		 *
		 * @since 1.6.15
		 * @param string $url URL to check.
		 * @return bool
		 */
		private static function is_local_url( $url ) {
			$host = wp_parse_url( trim( (string) $url ), PHP_URL_HOST );

			if ( empty( $host ) ) {
				return true;
			}

			$local_hosts = array();
			foreach ( array( home_url(), site_url(), content_url() ) as $local ) {
				$local_host = wp_parse_url( $local, PHP_URL_HOST );
				if ( is_string( $local_host ) && '' !== $local_host ) {
					$local_hosts[] = strtolower( $local_host );
				}
			}

			return in_array( strtolower( $host ), $local_hosts, true );
		}

		/**
		 * Check that a URL uses the http or https scheme.
		 *
		 * @since 1.6.15
		 * @param string $url URL to check.
		 * @return bool
		 */
		private static function is_http_url( $url ) {
			$scheme = wp_parse_url( trim( $url ), PHP_URL_SCHEME );

			return is_string( $scheme ) && in_array( strtolower( $scheme ), array( 'http', 'https' ), true );
		}
	}
	new BB_Ultimate_Addon_Helper();
}
