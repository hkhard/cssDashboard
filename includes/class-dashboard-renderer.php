<?php

class CSS_Dashboard_Renderer
{
    private $config;
    private $theme_colors;

    public function __construct($config, $theme_colors = array())
    {
        $this->config = $config;
        $this->theme_colors = $theme_colors;
    }

    public function render()
    {
        $is_iframe = isset($_GET['css_dashboard_iframe']);
        ob_start();

        if ($is_iframe) {
            $this->render_iframe_header();
        }
        ?>
        <style>
            :root {
                <?php if (!empty($this->theme_colors['primary'])): ?>
                    --dashboard-primary:
                        <?php echo esc_attr($this->theme_colors['primary']); ?>
                    ;
                <?php endif; ?>
                <?php if (!empty($this->theme_colors['accent'])): ?>
                    --dashboard-accent:
                        <?php echo esc_attr($this->theme_colors['accent']); ?>
                    ;
                <?php endif; ?>
                <?php if (!empty($this->theme_colors['surface'])): ?>
                    --dashboard-bg-surface:
                        <?php echo esc_attr($this->theme_colors['surface']); ?>
                    ;
                    --dashboard-bg-body:
                        <?php echo esc_attr($this->theme_colors['surface']); ?>
                    ;
                    --dashboard-bg-alt: rgba(255, 255, 255, 0.05);
                    --dashboard-border: rgba(255, 255, 255, 0.1);
                <?php endif; ?>
                <?php if (!empty($this->theme_colors['text'])): ?>
                    --dashboard-text-main:
                        <?php echo esc_attr($this->theme_colors['text']); ?>
                    ;
                <?php endif; ?>
            }
        </style>
        <div class="css-dashboard-wrapper <?php echo $is_iframe ? 'css-dashboard--iframe' : ''; ?>">
            <?php if (!$is_iframe): ?>
                <header class="dashboard-header">
                    <h1><?php echo esc_html($this->config['title']); ?></h1>
                </header>
            <?php endif; ?>

            <div class="dashboard-grid">
                <?php foreach ($this->config['sections'] as $section): ?>
                    <?php
                    if ($is_iframe && isset($_GET['section_id']) && $_GET['section_id'] !== $section['id'])
                        continue;

                    $column_class = '';
                    if (!empty($section['columns']) && in_array(intval($section['columns']), array(1, 2, 3))) {
                        $column_class = 'component-grid--' . intval($section['columns']);
                    }
                    ?>
                    <section class="dashboard-section" id="section-<?php echo esc_attr($section['id']); ?>">
                        <?php if (!$is_iframe): ?>
                            <h2><?php echo esc_html($section['title']); ?></h2>
                        <?php endif; ?>
                        <div class="component-grid <?php echo esc_attr($column_class); ?>">
                            <?php foreach ($section['components'] as $component): ?>
                                <?php echo $this->render_component($component); ?>
                            <?php endforeach; ?>
                        </div>
                    </section>
                <?php endforeach; ?>
            </div>

            <?php // CSS-only Drill-down Modals ?>
            <?php foreach ($this->config['sections'] as $section): ?>
                <?php foreach ($section['components'] as $component): ?>
                    <?php if (isset($component['drill_down'])): ?>
                        <div class="drill-down-overlay" id="drill-down-<?php echo esc_attr($component['id']); ?>">
                            <div class="drill-down-modal">
                                <a href="#" class="drill-down-close">&times;</a>
                                <div class="drill-down-content">
                                    <h3><?php echo esc_html($component['drill_down']['title']); ?></h3>
                                    <div class="drill-down-body">
                                        <?php echo $component['drill_down']['content']; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                <?php endforeach; ?>
            <?php endforeach; ?>
        </div>
        <?php
        if ($is_iframe) {
            $this->render_iframe_footer();
        }
        return ob_get_clean();
    }

    private function render_iframe_header()
    {
        $interval = isset($_GET['refresh']) ? intval($_GET['refresh']) : 0;
        ?>
        <!DOCTYPE html>
        <html <?php language_attributes(); ?>>

        <head>
            <meta charset="<?php bloginfo('charset'); ?>">
            <?php if ($interval > 0): ?>
                <meta http-equiv="refresh" content="<?php echo $interval; ?>">
            <?php endif; ?>
            <style>
                body {
                    margin: 0;
                    padding: 0;
                    background:
                        <?php echo !empty($this->theme_colors['surface']) ? esc_attr($this->theme_colors['surface']) : 'transparent'; ?>
                    ;
                    overflow: hidden;
                }

                .css-dashboard-wrapper {
                    padding: 0;
                    min-height: auto;
                    background: transparent !important;
                }
            </style>
            <?php
            wp_print_styles('dashicons');
            wp_print_styles('css-dashboard-core');
            wp_print_styles('css-dashboard-components');
            ?>
        </head>

        <body>
            <?php
    }

    private function render_iframe_footer()
    {
        ?>
        </body>

        </html>
        <?php
    }

    private function render_component($component)
    {
        $output = '';

        // If component has a specific refresh, wrap it in an iframe
        if (isset($component['refresh']) && !isset($_GET['css_dashboard_iframe'])) {
            $iframe_args = array(
                'page' => 'css-dashboard',
                'css_dashboard_iframe' => 1,
                'section_id' => $component['parent_section_id'],
                'component_id' => $component['id'],
                'refresh' => $component['refresh']
            );

            // Pass theme colors to iframe
            if (!empty($this->theme_colors['primary']))
                $iframe_args['theme_primary'] = ltrim($this->theme_colors['primary'], '#');
            if (!empty($this->theme_colors['accent']))
                $iframe_args['theme_accent'] = ltrim($this->theme_colors['accent'], '#');
            if (!empty($this->theme_colors['surface']))
                $iframe_args['theme_surface'] = ltrim($this->theme_colors['surface'], '#');
            if (!empty($this->theme_colors['text']))
                $iframe_args['theme_text'] = ltrim($this->theme_colors['text'], '#');

            $iframe_url = add_query_arg($iframe_args, admin_url('admin.php'));

            return sprintf(
                '<div class="component-iframe-wrapper" style="height: %s;">
					<iframe src="%s" scrolling="no" frameborder="0" style="width: 100%%; height: 100%%; border: none;"></iframe>
				</div>',
                isset($component['height']) ? $component['height'] : '150px',
                esc_url($iframe_url)
            );
        }

        switch ($component['type']) {
            case 'stat':
                $drill_down_link = isset($component['drill_down']) ? '#drill-down-' . $component['id'] : '#';
                $output = sprintf(
                    '<a href="%s" class="stat-card stat-card--%s %s">
						<div class="stat-card__icon"><span class="dashicons %s"></span></div>
						<div class="stat-card__content">
							<div class="stat-card__label">%s</div>
							<div class="stat-card__value">%s</div>
						</div>
					</a>',
                    esc_url($drill_down_link),
                    esc_attr($component['color']),
                    isset($component['drill_down']) ? 'stat-card--drillable' : '',
                    esc_attr($component['icon']),
                    esc_html($component['title']),
                    esc_html($component['value'])
                );
                break;
        }

        return $output;
    }
}
