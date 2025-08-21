<?php
if (!defined('ABSPATH')) exit;

class PCD_Admin {

    public function __construct() {
        add_action('admin_menu', [$this, 'add_menu']);
        add_action('admin_enqueue_scripts', [$this, 'enqueue_assets']);
    }

    public function add_menu() {
        add_management_page(
            __('Plugin Conflict Detector', 'abpc-dconflict-detector'),
            __('Conflict Detector', 'abpc-dconflict-detector'),
            'manage_options',
            'plugin-conflict-detector',
            [$this, 'render_page']
        );
    }
    public function create_admin_page() {
        require_once plugin_dir_path(__FILE__) . 'views/settings-page.php';
    }
    
    public function enqueue_assets($hook) {
        if ($hook !== 'tools_page_plugin-conflict-detector') return;

        wp_enqueue_style('pcd-admin', plugin_dir_url(__FILE__) . '../assets/css/admin.css', [], '1.0');
        wp_enqueue_script('pcd-admin', plugin_dir_url(__FILE__) . '../assets/js/admin.js', ['jquery'], '1.0', true);

        wp_localize_script('pcd-admin', 'PCD_Ajax', [
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce'    => wp_create_nonce('pcd_scan_nonce')
        ]);
    }

    public function render_page() {
        ?>
   <div class="wrap">
    <h1><?php esc_html_e('Plugin Conflict Detector', 'abpc-dconflict-detector'); ?></h1>
    <p><?php esc_html_e('Click the button below to scan for potential plugin conflicts.', 'abpc-dconflict-detector'); ?></p>
    <button id="pcd-scan-btn" class="button button-primary"><?php esc_html_e('Start Scan', 'abpc-dconflict-detector'); ?></button>
    <div id="pcd-scan-results"></div>
</div>

        <?php
    }

    
}

