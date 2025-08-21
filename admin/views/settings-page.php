<?php
if (!defined('ABSPATH')) {
    exit;
}
?>

<div class="wrap">
    <h1><?php echo esc_html(get_admin_page_title()); ?></h1>

    <form method="post" action="options.php">
        <?php
        // Output security fields for the registered setting "pcd_settings_group"
        settings_fields('pcd_settings_group');

        // Output all settings sections added to the 'plugin-conflict-detector' page
        do_settings_sections('plugin-conflict-detector');
        ?>

        <p class="submit">
            <input type="submit" class="button-primary" value="<?php esc_attr_e('Save Settings', 'abpc-dconflict-detector'); ?>">
        </p>
    </form>
</div>
