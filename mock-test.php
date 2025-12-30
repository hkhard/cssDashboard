<?php
/**
 * Mock data generator for testing the CSS Dashboard without a full WordPress environment.
 * This simulates the functions that the dashboard-renderer expects.
 */

// Handle static assets when running via php -S
if (php_sapi_name() === 'cli-server') {
    $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    if (preg_match('/\.(?:css|js|png|jpg|jpeg|gif|svg|ico)$/', $path)) {
        return false;
    }
}

if (!function_exists('esc_html')) {
    function esc_html($text)
    {
        return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
    }
}
if (!function_exists('esc_attr')) {
    function esc_attr($text)
    {
        return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
    }
}
if (!function_exists('esc_url')) {
    function esc_url($text)
    {
        return $text;
    }
}
if (!function_exists('add_query_arg')) {
    function add_query_arg($args, $url)
    {
        $query = http_build_query($args);
        return $url . (strpos($url, '?') !== false ? '&' : '?') . $query;
    }
}
if (!function_exists('admin_url')) {
    function admin_url($path)
    {
        return $path;
    }
}
if (!function_exists('language_attributes')) {
    function language_attributes()
    {
        echo 'lang="en-US"';
    }
}
if (!function_exists('bloginfo')) {
    function bloginfo($key)
    {
        if ($key === 'charset')
            echo 'UTF-8';
    }
}
if (!function_exists('wp_print_styles')) {
    function wp_print_styles($handle)
    {
        if ($handle === 'css-dashboard-core')
            echo '<link rel="stylesheet" href="assets/css/dashboard-core.css">';
        if ($handle === 'css-dashboard-components')
            echo '<link rel="stylesheet" href="assets/css/components.css">';
        if ($handle === 'dashicons')
            echo '<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@wordpress/icons@latest/dist/index.css">';
    }
}

require_once 'includes/class-dashboard-renderer.php';

$mock_config = array(
    'title' => 'Mock Performance Dashboard',
    'sections' => array(
        array(
            'id' => 'full-width',
            'title' => 'Full Width Analysis (1 Column)',
            'columns' => 1,
            'components' => array(
                array(
                    'id' => 'system-health',
                    'parent_section_id' => 'full-width',
                    'type' => 'stat',
                    'title' => 'System Health Score',
                    'value' => '98/100',
                    'icon' => 'dashicons-thumbs-up',
                    'color' => 'success',
                    'height' => '100px'
                )
            )
        ),
        array(
            'id' => 'split-view',
            'title' => 'Split View (2 Columns)',
            'columns' => 2,
            'components' => array(
                array(
                    'id' => 'active-sessions',
                    'parent_section_id' => 'split-view',
                    'type' => 'stat',
                    'title' => 'Active Sessions',
                    'value' => rand(100, 500),
                    'icon' => 'dashicons-groups',
                    'color' => 'primary',
                    'refresh' => 10
                ),
                array(
                    'id' => 'error-logs',
                    'parent_section_id' => 'split-view',
                    'type' => 'stat',
                    'title' => 'Error Logs (Last 1hr)',
                    'value' => rand(0, 5),
                    'icon' => 'dashicons-warning',
                    'color' => 'warning',
                    'refresh' => 30
                )
            )
        ),
        array(
            'id' => 'real-time',
            'title' => 'Grid View (3 Columns)',
            'columns' => 3,
            'components' => array(
                array(
                    'id' => 'cpu-usage',
                    'parent_section_id' => 'real-time',
                    'type' => 'stat',
                    'title' => 'CPU Load',
                    'value' => rand(10, 90) . '%',
                    'icon' => 'dashicons-performance',
                    'color' => 'primary',
                    'refresh' => 5,
                    'drill_down' => array(
                        'title' => 'CPU Core Details',
                        'content' => '<p>Core 1: 45%</p><p>Core 2: 67%</p><p>Core 3: 12%</p><p>Core 4: 89%</p>'
                    )
                ),
                array(
                    'id' => 'mem-usage',
                    'parent_section_id' => 'real-time',
                    'type' => 'stat',
                    'title' => 'Memory',
                    'value' => rand(1, 16) . ' GB',
                    'icon' => 'dashicons-dashboard',
                    'color' => 'success',
                    'drill_down' => array(
                        'title' => 'Memory Allocation',
                        'content' => '<ul><li>System: 4GB</li><li>Apps: 8GB</li><li>Cache: 2GB</li></ul>'
                    )
                ),
                array(
                    'id' => 'disk-io',
                    'parent_section_id' => 'real-time',
                    'type' => 'stat',
                    'title' => 'Disk I/O',
                    'value' => rand(100, 500) . ' MB/s',
                    'icon' => 'dashicons-database',
                    'color' => 'primary',
                    'refresh' => 15
                )
            )
        )
    )
);

$mock_theme_colors = array();
if (isset($_GET['theme_primary']))
    $mock_theme_colors['primary'] = '#' . ltrim($_GET['theme_primary'], '#');
if (isset($_GET['theme_accent']))
    $mock_theme_colors['accent'] = '#' . ltrim($_GET['theme_accent'], '#');
if (isset($_GET['theme_surface']))
    $mock_theme_colors['surface'] = '#' . ltrim($_GET['theme_surface'], '#');
if (isset($_GET['theme_text']))
    $mock_theme_colors['text'] = '#' . ltrim($_GET['theme_text'], '#');

$renderer = new CSS_Dashboard_Renderer($mock_config, $mock_theme_colors);

// Handle iframe refresh request
if (isset($_GET['css_dashboard_iframe'])) {
    echo $renderer->render();
    exit;
}

// Render main page
?>
<!DOCTYPE html>
<html>

<head>
    <title>CSS Dashboard Mock Test</title>
    <link rel="stylesheet" href="assets/css/dashboard-core.css">
    <link rel="stylesheet" href="assets/css/components.css">
    <style>
        .theme-switcher {
            background: #eee;
            padding: 10px;
            margin-bottom: 20px;
            border-radius: 8px;
            display: flex;
            gap: 10px;
            align-items: center;
        }
    </style>
</head>

<body style="margin:0; padding: 20px;">
    <div class="theme-switcher">
        <strong>Theme Controls:</strong>
        <a href="mock-test.php">Default</a>
        <a href="mock-test.php?theme_primary=ff4b2b&theme_accent=ff416c">Vibrant Red</a>
        <a href="mock-test.php?theme_primary=11998e&theme_accent=38ef7d">Emerald</a>
        <a href="mock-test.php?theme_primary=000000&theme_surface=222222&theme_text=ffffff">Dark Mode</a>
    </div>
    <?php echo $renderer->render(); ?>
</body>

</html>