<?php

/**
 * Plugin Name: Load Css Js 
 * Description: Short description of the plugin
 * Version: 1.0.0
 * Author: bPlugins
 * Author URI: https://bplugins.com
 * License: GPLv3
 * License URI: https://www.gnu.org/licenses/gpl-3.0.txt
 * Text Domain: load-css-js
 */

if (!defined('ABSPATH')) {
	exit;
}

// Constants
define('RALCJ_VERSION', isset($_SERVER['HTTP_HOST']) && 'localhost' === $_SERVER['HTTP_HOST'] ? time() : '1.0.0');
define('RALCJ_DIR_URL', plugin_dir_url(__FILE__));
define('RALCJ_DIR_PATH', plugin_dir_path(__FILE__));

if (!class_exists('RALCJPlugin')) {
	class RALCJPlugin
	{

		function __construct()
		{
			add_action('init', [$this, 'onInit']);
			add_action('enqueue_block_assets', [$this, 'load_swiper_css_js']);
			add_shortcode('slider', [$this, 'slider_short_code']);
			add_filter('manage_slider_posts_columns', [$this, 'manageColumns']);
			add_action('manage_slider_posts_custom_column', [$this, 'manageCustomColumns'], 10, 2);
			add_action('admin_enqueue_scripts', [$this, 'RALCJ_admin_enqueue_script']);
		}

		function onInit()
		{
			register_block_type(__DIR__ . '/build');


			register_post_type('slider', [
				'labels' => [
					'name'                  => _x('Sliders', 'Post type general name', 'load-css-js'),
					'singular_name'         => _x('Slider', 'Post type singular name', 'load-css-js'),
					'menu_name'             => _x('Sliders', 'Admin Menu text', 'load-css-js'),
					'name_admin_bar'        => _x('Slider', 'Add New on Toolbar', 'load-css-js'),
					'add_new'               => __('Add New', 'load-css-js'),
					'add_new_item'          => __('Add New slider', 'load-css-js'),
					'new_item'              => __('New slider', 'load-css-js'),
					'edit_item'             => __('Edit slider', 'load-css-js'),
					'view_item'             => __('View slider', 'load-css-js'),
					'all_items'             => __('All sliders', 'load-css-js'),
					'search_items'          => __('Search sliders', 'load-css-js'),
					'parent_item_colon'     => __('Parent sliders:', 'load-css-js'),
					'not_found'             => __('No sliders found.', 'load-css-js'),
					'not_found_in_trash'    => __('No sliders found in Trash.', 'load-css-js'),

				],

				'description'        => 'Slider custom post type.',
				'public'             => true,
				'publicly_queryable' => true,
				'show_ui'            => true,
				'show_in_menu'       => true,
				'query_var'          => true,
				'rewrite'            => array('slug' => 'sliders'),
				'capability_type'    => 'post',
				'has_archive'        => true,
				'hierarchical'       => false,
				'menu_position'      => 21,
				'supports'           => array('title', 'editor', 'author', 'thumbnail'),
				'taxonomies'         => array('category', 'post_tag'),
				'show_in_rest'       => true,
				'template'           => [
					['ralcj/load-css-js']
				],
				'template_lock'      => 'all',
				'menu_icon' => 'dashicons-images-alt2',

			]);
		}

		function load_swiper_css_js()
		{
			// Swiper JS
			wp_enqueue_script(
				'swiper_script',
				RALCJ_DIR_URL . 'src/swiper/swiper-bundle.min.js',
				[],
				RALCJ_VERSION,
				true
			);

			// Swiper CSS
			wp_enqueue_style(
				'swiper_style',
				RALCJ_DIR_URL . 'src/swiper/swiper-bundle.min.css',
				[],
				RALCJ_VERSION

			);
		}


		
		function slider_short_code($atts)
		{
			$post_id = $atts['id'];
			$post = get_post($post_id);

			if (!$post) {
				return '';
			}

			if (post_password_required($post)) {
				return get_the_password_form($post);
			}

			switch ($post->post_status) {
				case 'publish':
					return $this->displayContent($post);

				case 'private':
					if (current_user_can('read_private_posts')) {
						return $this->displayContent($post);
					}
					return '';

				case 'draft':
				case 'pending':
				case 'future':
					if (current_user_can('edit_post', $post_id)) {
						return $this->displayContent($post);
					}
					return '';

				default:
					return '';
			}
		}




			function manageColumns($defaults)
		{
			unset($defaults['date']);
			$defaults['shortcode'] = 'ShortCode';
			$defaults['date'] = 'Date';
			return $defaults;
		}

		function manageCustomColumns($column_name, $post_id)
		{
			if ($column_name == 'shortcode') {
				echo '<div class="bPlAdminShortcode" id="bPlAdminShortcode-' . esc_attr($post_id) . '">
						<input value="[slider id=' . esc_attr($post_id) . ']" onclick="copyBPlAdminShortcode(\'' . esc_attr($post_id) . '\')" readonly>
						<span class="tooltip">Copy To Clipboard</span>
					  </div>';
			}
		}



		function displayContent($post)
		{
			$blocks = parse_blocks($post->post_content);
			return render_block($blocks[0]);
		}

		function RALCJ_admin_enqueue_script()
		{
			global $typenow;

			if ('slider' === $typenow) {
				wp_enqueue_script('shortcode-js', RALCJ_DIR_URL . './build/shortcode.js', [], RALCJ_VERSION, true);
				wp_enqueue_style('shortcode-css', RALCJ_DIR_URL . './build/shortcode.css', RALCJ_VERSION);
			}
		}

	}

	new RALCJPlugin();
}
