<?php
/**
 * Plugin Name: CSS-only Configurable Dashboard
 * Description: A self-contained, CSS-only dashboard framework for WordPress.
 * Version: 1.0.0
 * Author: Antigravity
 */

if (!defined('ABSPATH')) {
    exit;
}

require_once plugin_dir_path(__FILE__) . 'includes/class-dashboard-renderer.php';

class CSS_Dashboard_Plugin
{
    public function __construct()
    {
        add_action('admin_menu', array($this, 'add_menu_page'));
        add_action('admin_enqueue_scripts', array($this, 'enqueue_assets'));
    }

    public function add_menu_page()
    {
        add_menu_page(
            'CSS Dashboard',
            'CSS Dashboard',
            'manage_options',
            'css-dashboard',
            array($this, 'render_dashboard'),
            'dashicons-dashboard',
            2
        );
    }

    public function enqueue_assets($hook)
    {
        if ('toplevel_page_css-dashboard' !== $hook) {
            return;
        }

        wp_enqueue_style('css-dashboard-core', plugin_dir_url(__FILE__) . 'assets/css/dashboard-core.css', array(), '1.0.0');
        wp_enqueue_style('css-dashboard-components', plugin_dir_url(__FILE__) . 'assets/css/components.css', array(), '1.0.0');
    }

    public function render_dashboard()
    {
        if (isset($_GET['css_dashboard_iframe'])) {
            $this->render_iframe_content();
            wp_die();
        }
        $config = $this->get_config();
        $theme_colors = $this->get_theme_colors();
        $renderer = new CSS_Dashboard_Renderer($config, $theme_colors);
        echo $renderer->render();
    }

    public function render_iframe_content()
    {
        $config = $this->get_config();
        $theme_colors = $this->get_theme_colors();
        $renderer = new CSS_Dashboard_Renderer($config, $theme_colors);
        echo $renderer->render();
    }

    private function get_config()
    {
        // This would ideally come from the database or a filter
        return apply_filters('css_dashboard_config', array(
            'title' => 'WordPress Health Dashboard',
            'sections' => array(
                array(
                    'id' => 'stats-row',
                    'title' => 'Real-time Stats',
                    'components' => array(
                        array(
                            'id' => 'users-stat',
                            'parent_section_id' => 'stats-row',
                            'type' => 'stat',
                            'title' => 'Total Users',
                            'value' => count(get_users()),
                            'icon' => 'dashicons-admin-users',
                            'color' => 'primary',
                            'refresh' => 60, // Refresh every 60s
                            'drill_down' => array(
                                'title' => 'User Breakdown',
                                'content' => '<p>Current user count: ' . count(get_users()) . '</p>'
                            )
                        ),
                        array(
                            'id' => 'posts-stat',
                            'parent_section_id' => 'stats-row',
                            'type' => 'stat',
                            'title' => 'Published Posts',
                            'value' => wp_count_posts()->publish,
                            'icon' => 'dashicons-admin-post',
                            'color' => 'success',
                            'drill_down' => array(
                                'title' => 'Post Statistics',
                                'content' => '<ul><li>Published: ' . wp_count_posts()->publish . '</li><li>Drafts: ' . wp_count_posts()->draft . '</li></ul>'
                            )
                        )
                    )
                )
            )
        ));
    }

    private function get_theme_colors()
    {
        $colors = array(
            'primary' => '',
            'accent' => '',
            'surface' => '',
            'text' => '',
        );

        // 1. Try Gutenberg Global Styles (Block Themes)
        if (function_exists('wp_get_global_styles')) {
            $global_colors = wp_get_global_styles(array('color', 'palette'));
            if (!empty($global_colors)) {
                // Typical mapping for block themes
                $colors['primary'] = !empty($global_colors['primary']) ? $global_colors['primary'] : '';
                $colors['accent'] = !empty($global_colors['accent']) ? $global_colors['accent'] : '';
            }
        }

        // 2. Try Customizer Colors (Classic Themes)
        if (empty($colors['primary'])) {
            $colors['primary'] = get_theme_mod('background_color') ? '#' . get_theme_mod('background_color') : '';
        }

        return apply_filters('css_dashboard_theme_colors', array_filter($colors));
    }
}

new CSS_Dashboard_Plugin();
