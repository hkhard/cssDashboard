# CSS-only WordPress Dashboard Framework

A self-contained, CSS-driven dashboard framework designed for speed, modern aesthetics, and ease of use by other coding agents within a WordPress plugin.

## Core Features
- **No AJAX/JavaScript**: All interactivity (tabs, toggles, drill-downs) is handled via CSS.
- **Configurable Refresh**: Uses an "iframe-lite" approach for real-time data updates without full page reloads or AJAX.
- **Atomized Components**: Reusable, BEM-structured CSS components (Stat Cards, Grids, etc.).
- **Drill-down Support**: CSS `:target` based detail views for exploring datasets.
- **Agent-Ready**: Configuration-driven (PHP array) for easy programmatic generation.

## How to Import & Use

### 1. Register the Plugin
Include `css-dashboard.php` in your WordPress plugin directory.

### 2. Configure the UI
Use the `css_dashboard_config` filter to define your sections and components:

```php
add_filter('css_dashboard_config', function($config) {
    $config['sections'][] = array(
        'id' => 'custom-section',
        'title' => 'My Data',
        'columns' => 2, // Optional: 1, 2, or 3 (default: auto-fill)
        'components' => array(
            array(
                'id' => 'my-stat',
                'parent_section_id' => 'custom-section',
                'type' => 'stat',
                'title' => 'Real-time Metric',
                'value' => get_custom_metric(),
                'icon' => 'dashicons-chart-line',
                'color' => 'primary',
                'refresh' => 30, // seconds
                'drill_down' => array(
                    'title' => 'Detailed Logs',
                    'content' => '<p>Log data from database...</p>'
                )
            )
        )
    );
    return $config;
});
```

### 3. CSS Customization
Override variables in `assets/css/dashboard-core.css` for custom branding:
- `--dashboard-primary`: Primary accent color.
- `--dashboard-bg-surface`: Card and surface backgrounds.
- `--dashboard-radius`: Global border radius.

## Component Types
Currently supports:
- `stat`: A metric card with icon, label, and value. Supports `drill_down` and `refresh`.

## Under the Hood
- **Drill-downs**: Uses anchor links (e.g., `#drill-down-user-stat`) and the CSS `:target` pseudo-class to show/hide modal overlays.
- **Local Refreshes**: If a component has a `refresh` key, the renderer wraps it in an `iframe`. This iframe reloads its own internal WordPress route at the specified interval, pulling fresh data from the database.
