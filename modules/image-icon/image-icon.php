<?php
/**
 *  UABB Image Icon Module file
 *
 *  @package UABB Image Icon Module
 */

if ( ! defined( 'FL_BUILDER_DEMO_URL' ) ) {
	define( 'FL_BUILDER_DEMO_URL', '' );
}

if ( ! defined( 'FL_BUILDER_OLD_DEMO_URL' ) ) {
	define( 'FL_BUILDER_OLD_DEMO_URL', '' );
}

if ( ! defined( 'FL_BUILDER_DEMO_CACHE_URL' ) ) {
	define( 'FL_BUILDER_DEMO_CACHE_URL', '' );
}



/**
 * Function that initializes Image Icon Module
 *
 * @class ImageIconModule
 */
class ImageIconModule extends FLBuilderModule {

	/**
	 * Variable for Image Icon module
	 *
	 * @var mixed|null
	 */
	public $data = null;

	/**
	 * Variable for Image Icon module
	 *
	 * @protected
	 * @var mixed|null
	 */
	protected $_editor = null;

	/**
	 * Constructor function that constructs default values for the Image icon Module
	 *
	 * @method __construct
	 */
	public function __construct() {
		parent::__construct(
			array(
				'name'        => __( 'Image / Icon', 'uabb' ),
				'description' => __( 'Image / Icon with effect', 'uabb' ),
				'category'    => BB_Ultimate_Addon_Helper::module_cat( BB_Ultimate_Addon_Helper::$basic_modules ),
				'group'       => defined( 'UABB_CAT' ) ? UABB_CAT : '',
				'dir'         => BB_ULTIMATE_ADDON_DIR . 'modules/image-icon/',
				'url'         => BB_ULTIMATE_ADDON_URL . 'modules/image-icon/',
				'icon'        => 'format-image.svg',
			)
		);

		$this->add_css( 'font-awesome' );
	}


	/**
	 * Function to update the Image src
	 *
	 * @method update
	 * @param object $settings {object}.
	 * @return object
	 */
	public function update( $settings ) {
		// Make sure we have a photo_src property.
		if ( ! isset( $settings->photo_src ) ) {
			$settings->photo_src = '';
		}

		// Cache the attachment data.
		$data = FLBuilderPhoto::get_attachment_data( $settings->photo );

		if ( $data ) {
			$settings->data = $data;
		}

		// Save a crop if necessary.
		$this->crop();

		return $settings;
	}

	/**
	 * Function to delete the path if not required
	 *
	 * @method delete
	 * @return void
	 */
	public function delete() {
		$cropped_path = $this->_get_cropped_path();

		if ( file_exists( $cropped_path['path'] ) && $this->_is_in_cache_dir( $cropped_path['path'] ) ) {
			unlink( $cropped_path['path'] ); //phpcs:ignore WordPress.WP.AlternativeFunctions.unlink_unlink
		}
	}

	/**
	 * Function for cropping the image
	 *
	 * @method crop
	 * @return string|false
	 */
	public function crop() {
		// Delete an existing crop if it exists.
		$this->delete();

		// Do a crop.
		if ( ! empty( $this->settings->image_style ) && 'simple' !== $this->settings->image_style && 'custom' !== $this->settings->image_style ) {

			$editor = $this->_get_editor();

			if ( ! $editor || is_wp_error( $editor ) ) {
				return false;
			}

			$cropped_path = $this->_get_cropped_path();
			$size         = $editor->get_size();
			$new_width    = $size['width'];
			$new_height   = $size['height'];

			// Initialize crop ratios to prevent undefined variables.
			$ratio_1 = 1;
			$ratio_2 = 1;

			// Get the crop ratios.
			if ( 'circle' === $this->settings->image_style ) {
				$ratio_1 = 1;
				$ratio_2 = 1;
			} elseif ( 'square' === $this->settings->image_style ) {
				$ratio_1 = 1;
				$ratio_2 = 1;
			}

			// Get the new width or height.
			if ( $size['width'] / $size['height'] < $ratio_1 ) {
				$new_height = $size['width'] * $ratio_2;
			} else {
				$new_width = $size['height'] * $ratio_1;
			}

			// Make sure we have enough memory to crop.
			@ini_set( 'memory_limit', '300M' ); // @codingStandardsIgnoreLine.

			// Crop the photo.
			$editor->resize( $new_width, $new_height, true );

			// Save the photo.
			$editor->save( $cropped_path['path'] );

			// Return the new url.
			return $cropped_path['url'];
		}

		return false;
	}

	/**
	 * Function that gets the data for the Image Icon module.
	 *
	 * @method get_data
	 * @return object
	 */
	public function get_data() {
		if ( ! $this->data ) {

			// Photo source is set to "url".
			if ( 'url' === $this->settings->photo_source ) {
				$this->data                = new stdClass();
				$this->data->url           = $this->settings->photo_url;
				$this->settings->photo_src = $this->settings->photo_url;
			} elseif ( is_object( $this->settings->photo ) ) {
				$this->data = $this->settings->photo;
			} else {
				$this->data = FLBuilderPhoto::get_attachment_data( $this->settings->photo );
			}

			// Data object is empty, use the settings cache.
			if ( ! $this->data && isset( $this->settings->data ) ) {
				$this->data = $this->settings->data;
			}
		}

		return $this->data;
	}

	/**
	 * Function that gets classes for the Photo image
	 *
	 * @method get_classes
	 * @return string
	 */
	public function get_classes() {
		$classes = array( 'uabb-photo-img' );

		if ( 'library' === $this->settings->photo_source ) {

			if ( ! empty( $this->settings->photo ) ) {

				$data = self::get_data();

				if ( is_object( $data ) ) {
					$classes[] = 'wp-image-' . $data->id;

					if ( isset( $data->sizes ) ) {

						foreach ( $data->sizes as $key => $size ) {

							if ( $size->url === $this->settings->photo_src ) {
								$classes[] = 'size-' . $key;
								break;
							}
						}
					}
				}
			}
		}

		return implode( ' ', $classes );
	}
	/**
	 * Function that gets the src for the Uncropped Image URL
	 *
	 * @method get_src
	 * @return string|null
	 */
	public function get_src() {
		$src = $this->_get_uncropped_url();

		// Return a cropped photo.
		if ( $this->_has_source() && ! empty( $this->settings->image_style ) ) {

			$cropped_path = $this->_get_cropped_path();

			// See if the cropped photo already exists.
			if ( file_exists( $cropped_path['path'] ) ) {
				$src = $cropped_path['url'];
			} elseif ( stristr( $src, FL_BUILDER_DEMO_URL ) && ! stristr( FL_BUILDER_DEMO_URL, $_SERVER['HTTP_HOST'] ) ) {
				$src = $this->_get_cropped_demo_url();
			} elseif ( stristr( $src, FL_BUILDER_OLD_DEMO_URL ) ) {
				$src = $this->_get_cropped_demo_url();
			} else {

				$url = $this->crop();

				if ( $url ) {
					$src = $url;
				}
			}
		}

		return $src;
	}


	/**
	 * Function that gets the alternate value of the Image
	 *
	 * @method get_alt
	 * @return string|null
	 */
	public function get_alt() {
		$photo = $this->get_data();

		if ( ! empty( $photo->alt ) ) {
			return htmlspecialchars( $photo->alt, ENT_QUOTES, 'UTF-8' );  // Added 'UTF-8' encoding.
		} elseif ( ! empty( $photo->description ) ) {
			return htmlspecialchars( $photo->description, ENT_QUOTES, 'UTF-8' );  // Added 'UTF-8' encoding.
		} elseif ( ! empty( $photo->caption ) ) {
			return htmlspecialchars( $photo->caption, ENT_QUOTES, 'UTF-8' );  // Added 'UTF-8' encoding.
		} elseif ( ! empty( $photo->title ) ) {
			return htmlspecialchars( $photo->title, ENT_QUOTES, 'UTF-8' );  // Added 'UTF-8' encoding.
		}

		return null;
	}

	/**
	 * Function that checks for the source
	 *
	 * @method _has_source
	 * @protected
	 * @return boolean
	 */
	protected function _has_source() {
		if ( 'url' === $this->settings->photo_source && ! empty( $this->settings->photo_url ) ) {
			return true;
		} elseif ( 'library' === $this->settings->photo_source && ! empty( $this->settings->photo_src ) ) {
			return true;
		}

		return false;
	}

	/**
	 * Function that gets the editor
	 *
	 * @method _get_editor
	 * @protected
	 */
	protected function _get_editor() {
		if ( $this->_has_source() && null === $this->_editor ) {

			$url_path  = $this->_get_uncropped_url();
			$file_path = BB_Ultimate_Addon_Helper::get_local_image_path( $url_path );

			if ( '' !== $file_path ) {
				$this->_editor = wp_get_image_editor( $file_path );
			} else {
				// Remote photos go through the safe HTTP API, never straight into the image editor.
				$tmp_file = BB_Ultimate_Addon_Helper::download_remote_image( $url_path );

				if ( '' !== $tmp_file ) {
					// The temp file has no image extension, so pass its type for editor selection.
					$this->_editor = wp_get_image_editor( $tmp_file, array( 'mime_type' => wp_get_image_mime( $tmp_file ) ) );
					wp_delete_file( $tmp_file );
				}
			}
		}

		return $this->_editor;
	}

	/**
	 * Function that gets the cropped path
	 *
	 * @method _get_cropped_path
	 * @return array
	 * @protected
	 */
	protected function _get_cropped_path() {
		$allowed_styles = array( 'simple', 'circle', 'square', 'custom' );
		$crop           = ( ! empty( $this->settings->image_style ) && in_array( $this->settings->image_style, $allowed_styles, true ) ) ? $this->settings->image_style : 'simple';
		$url            = $this->_get_uncropped_url();
		$cache_dir      = FLBuilderModel::get_cache_dir();

		if ( empty( $url ) ) {
			$filename = uniqid(); // Return a file that doesn't exist.
		} else {

			if ( stristr( $url, '?' ) ) {
				$parts = explode( '?', $url );
				$url   = $parts[0];
			}

			$pathinfo = pathinfo( $url );
			$dir      = $pathinfo['dirname'];
			$ext      = $pathinfo['extension'];
			$name     = wp_basename( $url, ".$ext" );
			$new_ext  = strtolower( $ext );
			$filename = sanitize_file_name( "{$name}-{$crop}.{$new_ext}" );
		}

		return array(
			'filename' => $filename,
			'path'     => $cache_dir['path'] . $filename,
			'url'      => $cache_dir['url'] . $filename,
		);
	}

	/**
	 * Check that a cropped file path resolves inside the Beaver Builder cache directory.
	 *
	 * @since 1.6.14
	 * @param string $path Absolute file path to check.
	 * @return bool
	 */
	protected function _is_in_cache_dir( $path ) {
		$cache_dir  = FLBuilderModel::get_cache_dir();
		$cache_real = realpath( $cache_dir['path'] );
		$file_dir   = realpath( dirname( $path ) );

		if ( false === $cache_real || false === $file_dir ) {
			return false;
		}

		return trailingslashit( $file_dir ) === trailingslashit( $cache_real );
	}

	/**
	 * Functions that gets the uncropped URL of the Image
	 *
	 * @method _get_uncropped_url
	 * @return string
	 * @protected
	 */
	protected function _get_uncropped_url() {
		if ( 'url' === $this->settings->photo_source ) {
			$url = $this->settings->photo_url;
		} elseif ( ! empty( $this->settings->photo_src ) ) {
			$url = $this->settings->photo_src;
		} else {
			$url = '';
		}

		return $url;
	}

	/**
	 * Functions that gets the cropped demo URL
	 *
	 * @protected
	 * @return string
	 */
	protected function _get_cropped_demo_url() {
		$info = $this->_get_cropped_path();

		return FL_BUILDER_DEMO_CACHE_URL . $info['filename'];
	}
	/**
	 * Ensure backwards compatibility with old settings.
	 *
	 * @since 1.14.0
	 * @param object $settings A module settings object.
	 * @param object $helper A settings compatibility helper.
	 * @return object
	 */
	public function filter_settings( $settings, $helper ) {

		$version_bb_check        = UABB_Lite_Compatibility::check_bb_version();
		$page_migrated           = UABB_Lite_Compatibility::check_old_page_migration();
		$stable_version_new_page = UABB_Lite_Compatibility::check_stable_version_new_page();

		if ( $version_bb_check && ( 'yes' === $page_migrated || 'yes' === $stable_version_new_page ) ) {

			// Handle opacity fields.
			$helper->handle_opacity_inputs( $settings, 'icon_bg_color_opc', 'icon_bg_color' );
			$helper->handle_opacity_inputs( $settings, 'icon_bg_hover_color_opc', 'icon_bg_hover_color' );
			$helper->handle_opacity_inputs( $settings, 'img_bg_color_opc', 'img_bg_color' );
			$helper->handle_opacity_inputs( $settings, 'img_bg_hover_color_opc', 'img_bg_hover_color' );

		} elseif ( $version_bb_check && 'yes' !== $page_migrated ) {

			// Handle opacity fields.
			$helper->handle_opacity_inputs( $settings, 'icon_bg_color_opc', 'icon_bg_color' );
			$helper->handle_opacity_inputs( $settings, 'icon_bg_hover_color_opc', 'icon_bg_hover_color' );
			$helper->handle_opacity_inputs( $settings, 'img_bg_color_opc', 'img_bg_color' );
			$helper->handle_opacity_inputs( $settings, 'img_bg_hover_color_opc', 'img_bg_hover_color' );
		}

		return $settings;
	}
}

/*
 * Condition to verify Beaver Builder version.
 * And accordingly render the required form settings file.
 *
 */
if ( UABB_Lite_Compatibility::check_bb_version() ) {
	require_once BB_ULTIMATE_ADDON_DIR . 'modules/image-icon/image-icon-bb-2-2-compatibility.php';
} else {
	require_once BB_ULTIMATE_ADDON_DIR . 'modules/image-icon/image-icon-bb-less-than-2-2-compatibility.php';
}
