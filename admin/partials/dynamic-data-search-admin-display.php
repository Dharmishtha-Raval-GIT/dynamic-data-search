<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly
/**
 * Admin Overview Page: Dynamic Data Search
 *
 * This is the plugin "Overview" or "About" screen.
 * It displays all features, including newly added ones.
 *
 * File: admin/partials/dynamic-data-search-admin-display.php
 */
?>

<div class="wrap dynamic-data-search-admin-wrap">
    <h1><?php esc_html_e( 'Dynamic Data Search – Overview', 'dynamic-data-search' ); ?></h1>

    <p class="description" style="font-size:15px;margin-bottom:25px;">
        <?php esc_html_e( 'A Fast and Powerful Ajax Search Plugin for Wordpress, Supporting Posts, Pages, Products, Templates, and Taxonomies — With Instant Data Results.', 'dynamic-data-search' ); ?>
    </p>

    <hr>

    <h2><?php esc_html_e( '✨ What’s Included', 'dynamic-data-search' ); ?></h2>

    <div style="display:flex;gap:25px;margin-top:20px;align-items:flex-start;">

        <!-- LEFT COLUMN -->
        <div style="flex:1;">

            <div class="card" style="margin-top:16px;padding:20px;background:#fff;border:1px solid #ddd;border-radius:6px;">
                <h2><?php esc_html_e( 'Shortcode', 'dynamic-data-search' ); ?></h2>
                <p><?php esc_html_e( 'You can place the data search box anywhere the shortcode is supported:', 'dynamic-data-search' ); ?></p>
                <pre style="background:#f7f7f7;padding:10px;border-radius:4px;"><?php esc_html_e( '[ddsp_data_search]', 'dynamic-data-search' ); ?></pre>
            </div>
            
            <div class="card">
                <h2><?php esc_html_e( '🔍 Core Search Features', 'dynamic-data-search' ); ?></h2>
                <ul style="margin-left:20px;line-height:1.7;">
                    <li><?php esc_html_e( 'Instant AJAX search results (no refresh)', 'dynamic-data-search' ); ?></li>
                    <li><?php esc_html_e( 'Keyword highlighting using &lt;mark&gt;', 'dynamic-data-search' ); ?></li>
                    <li><?php esc_html_e( 'Search by:', 'dynamic-data-search' ); ?>
                        <ul style="margin-left:20px;">
                            <li><?php esc_html_e( 'Posts', 'dynamic-data-search' ); ?></li>
                            <li><?php esc_html_e( 'Pages', 'dynamic-data-search' ); ?></li>
                            <li><?php esc_html_e( 'Custom Post Types', 'dynamic-data-search' ); ?></li>
                            <li><?php esc_html_e( 'WooCommerce Products', 'dynamic-data-search' ); ?></li>
                            <li><?php esc_html_e( 'Taxonomies', 'dynamic-data-search' ); ?></li>
                            <li><?php esc_html_e( 'Gutenberg Templates (wp_template / wp_template_part)', 'dynamic-data-search' ); ?></li>
                        </ul>
                    </li>
                    <li><?php esc_html_e( 'Custom Search Page override', 'dynamic-data-search' ); ?></li>
                    <li><?php esc_html_e( 'Grid & List Layouts', 'dynamic-data-search' ); ?></li>
                    <li><?php esc_html_e( 'Load More (AJAX)', 'dynamic-data-search' ); ?></li>
                </ul>
            </div>

            <div class="card">
                <h2><?php esc_html_e( '🎨 Design & Styling Controls', 'dynamic-data-search' ); ?></h2>
                <ul style="margin-left:20px;line-height:1.7;">
                    <li><?php esc_html_e( 'Font color', 'dynamic-data-search' ); ?></li>
                    <li><?php esc_html_e( 'Button background color', 'dynamic-data-search' ); ?></li>
                    <li><?php esc_html_e( 'Button hover color', 'dynamic-data-search' ); ?></li>
                    <li><?php esc_html_e( 'Button text color', 'dynamic-data-search' ); ?></li>
                    <li><?php esc_html_e( 'Button hover text color (NEW)', 'dynamic-data-search' ); ?></li>
                    <li><?php esc_html_e( 'Search grid background', 'dynamic-data-search' ); ?></li>
                    <li><?php esc_html_e( 'All styles output as CSS variables', 'dynamic-data-search' ); ?></li>
                </ul>
            </div>

            <div class="card">
                <h2><?php esc_html_e( '🧱 Gutenberg Template Search (NEW)', 'dynamic-data-search' ); ?></h2>

                <?php if ( wp_is_block_theme() ) : ?>
                    <p><?php esc_html_e( 'Your theme supports Gutenberg templates.', 'dynamic-data-search' ); ?><br>
                    <?php esc_html_e( 'Searching inside', 'dynamic-data-search' ); ?> <strong><?php esc_html_e( 'Site Editor Templates', 'dynamic-data-search' ); ?></strong> <?php esc_html_e( 'is enabled through the setting:', 'dynamic-data-search' ); ?> 
                        <strong><?php esc_html_e( '“Search Gutenberg Templates”', 'dynamic-data-search' ); ?></strong>.
                    </p>

                    <p style="margin-top:10px;color:#d63638;"><?php esc_html_e( 'Note: Templates appear in search only after they have been saved at least once in the Site Editor.
                        Open Appearance → Editor → Template, then click Save.', 'dynamic-data-search' ); ?></p>

                <?php else : ?>
                    <p style="color:#666;"><?php esc_html_e( 'Your current theme does not use the Gutenberg Site Editor. Template search is disabled automatically.', 'dynamic-data-search' ); ?></p>
                <?php endif; ?>
            </div>

            <div class="card">
                <h2><?php esc_html_e( '⚙️ Settings Page', 'dynamic-data-search' ); ?></h2>
                <p><?php esc_html_e( 'Configure all plugin controls from the Settings page:', 'dynamic-data-search' ); ?></p>
                <p>
                    <a href="<?php echo esc_url( admin_url('admin.php?page=dynamic-data-search-settings') ); ?>"
                       class="button button-primary"><?php esc_html_e( 'Open Settings', 'dynamic-data-search' ); ?>
                    </a>
                </p>
            </div>            
        </div>

        <!-- RIGHT COLUMN -->
        <div style="flex:1;">
            <div class="card">
                <h2><?php esc_html_e( '📸 Screenshots', 'dynamic-data-search' ); ?></h2>
                <h4><?php esc_html_e( '1. Data AJAX Dropdown', 'dynamic-data-search' ); ?></h4>
                <img src="<?php echo esc_url( plugin_dir_url( dirname(__FILE__) ) . 'assets/images/img-1.png' ); ?>" alt="" style="max-width:100%;margin-bottom:20px;">
                <img src="<?php echo esc_url( plugin_dir_url( dirname(__FILE__) ) . 'assets/images/img-2.png' ); ?>" alt="" style="max-width:100%;margin-bottom:20px;">
                <h4><?php esc_html_e( '2. Settings Panel', 'dynamic-data-search' ); ?></h4>
                <img src="<?php echo esc_url( plugin_dir_url( dirname(__FILE__) ) . 'assets/images/img-3.png' ); ?>" alt="" style="max-width:100%;margin-bottom:20px;">
                <h4><?php esc_html_e( '3. Grid Search Results', 'dynamic-data-search' ); ?></h4>
                <img src="<?php echo esc_url( plugin_dir_url( dirname(__FILE__) ) . 'assets/images/img-5.png' ); ?>" alt="" style="max-width:100%;margin-bottom:20px;">
                <h4><?php esc_html_e( '4. List Search Results', 'dynamic-data-search' ); ?></h4>
                <img src="<?php echo esc_url( plugin_dir_url( dirname(__FILE__) ) . 'assets/images/img-4.png' ); ?>" alt="" style="max-width:100%;margin-bottom:20px;">
            </div>
        </div>
    </div>

    <p style="margin-top:25px;color:#777;">
        <?php esc_html_e( 'For support or customization, contact the development team.', 'dynamic-data-search' ); ?>
    </p>

</div>

<style>
.dynamic-data-search-admin-wrap .card h2 {
    margin-top: 0;
}
.dynamic-data-search-admin-wrap .card {
    padding: 20px;
}
</style>
