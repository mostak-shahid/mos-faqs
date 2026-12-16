<?php

namespace MosPress\MosFaqs;

defined('ABSPATH') || exit;

use MosPress\MosFaqs\API\Ajax_API;
use MosPress\MosFaqs\API\Rest_API;
use MosPress\MosFaqs\Hook\Action_Hook;
use MosPress\MosFaqs\Hook\Filter_Hook;
use MosPress\MosFaqs\Core\Tools;
use MosPress\MosFaqs\Helpers\Utils;
use MosPress\MosFaqs\Profile\Profile;
class Plugin {
	public function __construct() {

		$this->define_admin_hooks();
		$this->define_public_hooks();

		Ajax_API::get_instance();
		Rest_API::get_instance();
		Action_Hook::get_instance();
		Filter_Hook::get_instance();
		Profile::get_instance();
		
		// Instantiate additional core classes
		new Utils();
		new Tools();
	}
	/**
	 * Register all of the hooks related to the admin area functionality
	 * of the plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 */
	private function define_admin_hooks()
	{
		add_action('admin_enqueue_scripts', [$this, 'admin_enqueue_scripts'], 9999);
	}

	/**
	 * Register all of the hooks related to the public-facing functionality
	 * of the plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 */
	private function define_public_hooks()
	{
		add_action('wp_enqueue_scripts', [$this, 'wp_enqueue_scripts']);
		// Save settings by ajax
		// add_action('wp_ajax_mos_faqs_ajax_callback', [$this, 'mos_faqs_ajax_callback']);
		// add_action('wp_ajax_nopriv_mos_faqs_ajax_callback', [$this, 'mos_faqs_ajax_callback']);
	}
	public function admin_enqueue_scripts()
	{
		wp_enqueue_style('mos-faqs-admin-styles', MOS_FAQS_URL . 'assets/css/admin.css', [], MOS_FAQS_VERSION);
	}
	public function wp_enqueue_scripts()
	{
		// wp_enqueue_style('mos-faqs-public-styles', MOS_FAQS_URL . 'assets/css/public.css', [], MOS_FAQS_VERSION);
	}
}
