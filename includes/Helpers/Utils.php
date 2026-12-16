<?php
namespace MosPress\MosFaqs\Helpers;
if ( ! defined( 'ABSPATH' ) ) exit;
use WP_Roles;
class Utils {
	public static function mos_faqs_is_plugin_page()
	{
		if (function_exists('get_current_screen')) {
			$current_screen = get_current_screen();
			// var_dump($current_screen->id);
			$pages = [];
			if (
				$current_screen->id == 'toplevel_page_mos-faqs'
				|| in_array($current_screen->id, $pages)
			) {
				return true;
			}
		}
		return false;
	}
	/**
	 * Get the client's IP address.
	 *
	 * @return string The client's IP address.
	 */
	public static function get_client_ip()
	{
		if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
			return sanitize_text_field( wp_unslash($_SERVER['HTTP_CLIENT_IP']));
		} elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
			return sanitize_text_field( wp_unslash($_SERVER['HTTP_X_FORWARDED_FOR']));
		} elseif (!empty($_SERVER['REMOTE_ADDR'])) {
			return sanitize_text_field( wp_unslash($_SERVER['REMOTE_ADDR']));
		}
	}


	public static function get_header_footer_kses() {
		return array(
			'script' => array(
				'type' => true,
				'src' => true,
				'async' => true,
				'defer' => true,
				'crossorigin' => true,
				'integrity' => true,
				'nonce' => true,
			),
			'style' => array(
				'type' => true,
				'media' => true,
			),
			'link' => array(
				'rel' => true,
				'href' => true,
				'type' => true,
				'media' => true,
				'crossorigin' => true,
				'integrity' => true,
			),
			'meta' => array(
				'name' => true,
				'content' => true,
				'charset' => true,
				'http-equiv' => true,
				'property' => true,
			),
		);
	}

	public static function mos_faqs_get_default_options()
	{
		$mos_faqs_default_options = [];
		$mos_faqs_default_options = apply_filters('mos_faqs_default_options_modify', $mos_faqs_default_options);
		return $mos_faqs_default_options;
	}

	public static function mos_faqs_get_default_options_details()
	{
		$mos_faqs_default_options_details = [];
		$mos_faqs_default_options_details = apply_filters('mos_faqs_default_options_details_modify', $mos_faqs_default_options_details);
		return $mos_faqs_default_options_details;
	}
	public static function mos_faqs_get_default_colors()
	{
		$mos_faqs_default_colors = [];
		$mos_faqs_default_colors = apply_filters('mos_faqs_default_colors_modify', $mos_faqs_default_colors);
		return $mos_faqs_default_colors;
	}

	public static function mos_faqs_get_default_gradients()
	{
		$mos_faqs_default_gradients = [];
		$mos_faqs_default_gradients = apply_filters('mos_faqs_default_gradients_modify', $mos_faqs_default_gradients);
		return $mos_faqs_default_gradients;
	}

	public static function mos_faqs_get_default_tables()
	{
		$mos_faqs_default_tables = [];
		$mos_faqs_default_tables = apply_filters('mos_faqs_default_tables_modify', $mos_faqs_default_tables);
		return $mos_faqs_default_tables;
	}

	// update_option('mos_faqs_options', mos_faqs_get_default_options());

	public static function mos_faqs_get_option()
	{
		$mos_faqs_options_database = get_option('mos_faqs_options', []);
		$mos_faqs_options = array_replace_recursive(self::mos_faqs_get_default_options(), $mos_faqs_options_database);
		return $mos_faqs_options;
	}
	public static function mos_faqs_get_option_details()
	{
		return self::mos_faqs_get_default_options_details();
	}

	public static function mos_faqs_hide_plugin_from_list($plugins) {
		// Only hide for non-administrators or specific users
		if (current_user_can('administrator')) {
			// Optionally hide even from admins
			// unset($plugins['mos-faqs/mos-faqs.php']);
		}

		// Hide from all users
		unset($plugins['mos-faqs/mos-faqs.php']);

		return $plugins;
	}
}