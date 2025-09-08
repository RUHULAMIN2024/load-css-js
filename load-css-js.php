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
			add_action('enqueue_block_assets', [$this, 'enqueue_admin_assets']);
			add_shortcode('slider', [$this, 'slider_short_code']);
			add_filter('widget_text', 'do_shortcode');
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
					'featured_image'        => _x('Slider Cover Image', 'Overrides the “Featured Image” phrase for this post type. Added in 4.3', 'load-css-js'),
					'set_featured_image'    => _x('Set cover image', 'Overrides the “Set featured image” phrase for this post type. Added in 4.3', 'load-css-js'),
					'remove_featured_image' => _x('Remove cover image', 'Overrides the “Remove featured image” phrase for this post type. Added in 4.3', 'load-css-js'),
					'use_featured_image'    => _x('Use as cover image', 'Overrides the “Use as featured image” phrase for this post type. Added in 4.3', 'load-css-js'),
					'archives'              => _x('Slider archives', 'The post type archive label used in nav menus. Default “Post Archives”. Added in 4.4', 'load-css-js'),
					'insert_into_item'      => _x('Insert into slider', 'Overrides the “Insert into post”/”Insert into page” phrase (used when inserting media into a post). Added in 4.4', 'load-css-js'),
					'uploaded_to_this_item' => _x('Uploaded to this slider', 'Overrides the “Uploaded to this post”/”Uploaded to this page” phrase (used when viewing media attached to a post). Added in 4.4', 'load-css-js'),
					'filter_items_list'     => _x('Filter sliders list', 'Screen reader text for the filter links heading on the post type listing screen. Default “Filter posts list”/”Filter pages list”. Added in 4.4', 'load-css-js'),
					'items_list_navigation' => _x('Sliders list navigation', 'Screen reader text for the pagination heading on the post type listing screen. Default “Posts list navigation”/”Pages list navigation”. Added in 4.4', 'load-css-js'),
					'items_list'            => _x('Sliders list', 'Screen reader text for the items list heading on the post type listing screen. Default “Posts list”/”Pages list”. Added in 4.4', 'load-css-js'),

				],

				'description'        => 'Slider custom post type.',
				'public'             => true,
				'publicly_queryable' => true,
				'show_ui'            => true,
				'show_in_menu'       => true,
				'query_var'          => true,
				'rewrite'            => array('slug' => 'slider'),
				'capability_type'    => 'post',
				'has_archive'        => true,
				'hierarchical'       => false,
				'menu_position'      => 22,
				'supports'           => array('title', 'editor', 'author', 'thumbnail'),
				'taxonomies'         => array('category', 'post_tag'),
				'show_in_rest'       => true,
				'template'           => [
					['core/heading', ['placeholder' => 'Add Slider Title']],
					['ralcj/load-css-js']
				],
				'template_lock'      => 'all',
				'menu_icon' => 'dashicons-images-alt2',

			]);
		}

		function enqueue_admin_assets()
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


		function slider_short_code($atts, $content)
		{
			$output = shortcode_atts(array(
				'name' => 'Ruhul',
			), $atts);
			extract($output);
			return "name: $name";
		}
	}

	new RALCJPlugin();
}
