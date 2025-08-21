<?php
/**
 * Plugin Name: Conflict Detector
 * Description: Detect and diagnose conflicts between active plugins with ease.
 * Version: 1.0.0
 * Author: Abdus Sattar
 * License: GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: abpc-dconflict-detector
 * Domain Path: /languages
 */


if (!defined('ABSPATH')) exit;

require_once plugin_dir_path(__FILE__) . 'includes/class-pcd-detector.php';
require_once plugin_dir_path(__FILE__) . 'admin/class-pcd-admin.php';



function pcd_init() {
    new PCD_Admin();
    new PCD_Detector();
}
add_action('plugins_loaded', 'pcd_init');