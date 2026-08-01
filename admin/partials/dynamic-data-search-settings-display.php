<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly
/**
 * Admin Page: Settings (Enable Post Types)
 */
?>

<div class="ddsp-wrap ddsp-settings-header">
    <h1><?php esc_html_e( 'Dynamic Data Search – Settings', 'dynamic-data-search' ); ?></h1>
    <p class="description"><?php esc_html_e( 'Configure Search Sources, Query Behavior, Result Layout, and Gutenberg Template Indexing.', 'dynamic-data-search' ); ?></p>

    <form method="post" action="options.php">
        <?php 
            settings_fields('dynamic_data_search_settings_group'); 
            
            // Fetch saved options
            $ddsp_post_types = get_post_types(['public' => true], 'objects');
            $ddsp_saved_post_types = get_option('ddsp_allowed_post_types');
            // Mark all as selected by default if option not saved yet
            if ($ddsp_saved_post_types === false || empty($ddsp_saved_post_types)) {
                $ddsp_saved_post_types = array_keys($ddsp_post_types);
            }

            // Get all public post types
            $ddsp_post_types = get_post_types(['public' => true], 'objects');
            // Exclude attachment from the list
            foreach ($ddsp_post_types as $ddsp_key => $ddsp_type) {
                if ($ddsp_type->name === 'attachment') {
                    unset($ddsp_post_types[$ddsp_key]);
                }
            }

            $ddsp_taxonomies = get_taxonomies(['public' => true], 'objects');
            $ddsp_saved_taxonomies = get_option('ddsp_allowed_taxonomies');

            if ($ddsp_saved_taxonomies === false || empty($ddsp_saved_taxonomies)) {
                $ddsp_saved_taxonomies = array_keys($ddsp_taxonomies);
            }
        ?>
        <h2 class="ddsp-section-title"><?php esc_html_e( 'Enable Post Types in Search', 'dynamic-data-search' ); ?></h2>
        <div class="ddsp-table-card">
            <table class="form-table ddsp-table">
                <tbody>
                <?php foreach ($ddsp_post_types as $ddsp_post_type): ?>
                    <tr class="ddsp-color-row">
                        <th><label><?php echo esc_html($ddsp_post_type->labels->name); ?></label></th>
                        <td>
                            <label>
                                <input 
                                    type="checkbox" 
                                    name="ddsp_allowed_post_types[]" 
                                    value="<?php echo esc_attr($ddsp_post_type->name); ?>"
                                    <?php checked(in_array($ddsp_post_type->name, $ddsp_saved_post_types)); ?>
                                />
                                <!-- Enable in search -->
                                <?php esc_html_e( 'Include in search', 'dynamic-data-search' ); ?>
                            </label>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <h2 class="ddsp-section-title"><?php esc_html_e( 'Enable Taxonomies (Categories / Tags) in Search', 'dynamic-data-search' ); ?></h2>
        <div class="ddsp-table-card">
            <table class="form-table ddsp-table">
                <tbody>
                    <?php foreach ($ddsp_taxonomies as $ddsp_taxonomy): ?>
                        <?php if ($ddsp_taxonomy->name === 'nav_menu' || $ddsp_taxonomy->name === 'link_category') continue; ?>
                        <tr class="ddsp-color-row">
                            <th><label><?php echo esc_html($ddsp_taxonomy->labels->name); ?></label></th>
                            <td>
                                <label>
                                    <input type="checkbox"
                                        name="ddsp_allowed_taxonomies[]"
                                        value="<?php echo esc_attr($ddsp_taxonomy->name); ?>"
                                        <?php checked(in_array($ddsp_taxonomy->name, $ddsp_saved_taxonomies)); ?>>
                                    <!-- Enable in search -->
                                    <?php esc_html_e( 'Include in search', 'dynamic-data-search' ); ?>
                                </label>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <h2 class="ddsp-section-title"><?php esc_html_e( 'Custom Search Page Override', 'dynamic-data-search' ); ?></h2>
        <?php 
            $ddsp_custom_search_enabled = get_option('ddsp_enable_custom_search', '1'); // Default: enabled
        ?>
        <div class="ddsp-table-card">
            <table class="form-table ddsp-table">
                <tbody>
                    <tr class="ddsp-color-row">
                        <th><label><?php esc_html_e( 'Enable Custom Search Page', 'dynamic-data-search' ); ?></label></th>
                        <td>
                            <label>
                                <input type="checkbox" 
                                    name="ddsp_enable_custom_search" 
                                    value="1" 
                                    <?php checked( $ddsp_custom_search_enabled, '1' ); ?>>
                                    <?php esc_html_e( 'Use Plugin’s Custom Search Template Instead of Theme’s search.php', 'dynamic-data-search' ); ?>
                            </label>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <h2 class="ddsp-section-title"><?php esc_html_e( 'Search Page Layout', 'dynamic-data-search' ); ?></h2>
        <?php $ddsp_search_layout = get_option('ddsp_search_layout', 'grid'); ?>
        <div class="ddsp-table-card">
            <table class="form-table ddsp-table">
                <tbody>
                    <tr class="ddsp-color-row">
                        <th><label><?php esc_html_e( 'Choose Search Result Layout', 'dynamic-data-search' ); ?></label></th>
                        <td>
                            <label>
                                <input type="radio" name="ddsp_search_layout" value="grid"
                                    <?php checked($ddsp_search_layout, 'grid'); ?>>
                                    <?php esc_html_e( 'Grid Layout', 'dynamic-data-search' ); ?>
                            </label><br>

                            <label>
                                <input type="radio" name="ddsp_search_layout" value="list"
                                    <?php checked($ddsp_search_layout, 'list'); ?>>
                                    <?php esc_html_e( 'List / Row Layout', 'dynamic-data-search' ); ?>
                            </label>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <?php
        $ddsp_is_block_theme = (
            ( function_exists('wp_is_block_theme') && wp_is_block_theme() )
            || current_theme_supports('block-templates')
        );
        
        if ( $ddsp_is_block_theme ) : ?>
            <h2 class="ddsp-section-title"><?php esc_html_e( 'Gutenberg Template Search Settings', 'dynamic-data-search' ); ?></h2>
            <div class="ddsp-table-card">
                <table class="form-table ddsp-table">
                    <tbody>
                        <tr class="ddsp-color-row">
                            <th scope="row">
                                <label for="ddsp_search_gutenberg_templates">
                                    <?php esc_html_e('Include Gutenberg Templates', 'dynamic-data-search'); ?>
                                </label>
                            </th>
                            <td class="ddsp_gutenberg_data">
                                <input type="checkbox"
                                    id="ddsp_search_gutenberg_templates"
                                    name="ddsp_search_gutenberg_templates"
                                    value="1"
                                    <?php checked(get_option('ddsp_search_gutenberg_templates', '0'), '1'); ?> />
                                    <?php esc_html_e('Enable this to search inside block templates (wp_template & wp_template_part). Recommended for FSE themes.', 'dynamic-data-search'); ?>
                                <?php
                                // Check if Gutenberg is active (block themes)
                                if ( wp_is_block_theme() ) {

                                    // Count saved templates
                                    $ddsp_saved_templates = wp_count_posts( 'wp_template' );
                                    $ddsp_saved_parts     = wp_count_posts( 'wp_template_part' );

                                    $ddsp_total_saved = intval( $ddsp_saved_templates->publish ) + intval( $ddsp_saved_parts->publish );

                                    if ( $ddsp_total_saved === 0 ) {
                                        echo '<p class="description" style="color:#d63638; margin-top:8px;">
                                            Note: No Gutenberg templates are stored in the database yet.
                                            Templates will appear in search results only after they are saved at least once.
                                            <br>Go to <strong>Appearance → Editor</strong>, open a template, and click <strong>Save</strong>.
                                        </p>';
                                    } else {
                                        echo '<p class="description" style="color:#666; margin-top:8px;">
                                            Tip: Gutenberg templates are searchable only after saving them once in Site Editor.
                                        </p>';
                                    }
                                }
                                ?>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>

            <h2 class="ddsp-section-title"><?php esc_html_e( 'Design Settings', 'dynamic-data-search' ); ?></h2>
            <div class="ddsp-table-card">
                <table class="form-table ddsp-table">
                    <tbody>
                        <!-- Primary Color -->
                        <tr class="ddsp-color-row">
                            <th scope="row">
                                <label for="ddsp_primary_color">
                                    <?php esc_html_e( 'Primary Color', 'dynamic-data-search' ); ?>
                                </label>
                            </th>
                            <td>
                                <input type="color" id="ddsp_primary_color" name="ddsp_button_bg_color"
                                    value="<?php echo esc_attr( get_option( 'ddsp_button_bg_color', '#2271b1' ) ); ?>">
                                <p class="ddsp-description">
                                    <?php esc_html_e( 'Main color used for buttons, highlights, and key accents across the search interface.', 'dynamic-data-search' ); ?>
                                </p>
                            </td>
                        </tr>

                        <!-- Hover Color (Auto-Darkened) -->
                        <tr class="ddsp-color-row">
                            <th scope="row">
                                <label for="ddsp_button_hover_color">
                                    <?php esc_html_e( 'Hover Color', 'dynamic-data-search' ); ?>
                                </label>
                            </th>
                            <td>
                                <input type="color" id="ddsp_button_hover_color" name="ddsp_button_hover_color"
                                    value="<?php echo esc_attr( get_option( 'ddsp_button_hover_color', '#1a5a91' ) ); ?>">
                                <p class="ddsp-description">
                                    <?php esc_html_e( 'Hover state color automatically generated from your primary accent — or customize manually for finer control.', 'dynamic-data-search' ); ?>
                                </p>
                            </td>
                        </tr>

                        <!-- Button Text Color -->
                        <tr class="ddsp-color-row">
                            <th scope="row">
                                <label for="ddsp_button_text_color">
                                    <?php esc_html_e( 'Button Text Color', 'dynamic-data-search' ); ?>
                                </label>
                            </th>
                            <td>
                                <input type="color" id="ddsp_button_text_color" name="ddsp_button_text_color"
                                    value="<?php echo esc_attr( get_option( 'ddsp_button_text_color', '#ffffff' ) ); ?>">
                                <p class="ddsp-description">
                                    <?php esc_html_e( 'Color of the text displayed on buttons such as "Search", "Load More", and "View All Results".', 'dynamic-data-search' ); ?>
                                </p>
                            </td>
                        </tr>

                        <!-- Button Hover Text Color -->
                        <tr class="ddsp-color-row">
                            <th scope="row">
                                <label for="ddsp_button_hover_text_color">
                                    <?php esc_html_e( 'Button Hover Text Color', 'dynamic-data-search' ); ?>
                                </label>
                            </th>
                            <td>
                                <input 
                                    type="color" 
                                    id="ddsp_button_hover_text_color" 
                                    name="ddsp_button_hover_text_color"
                                    value="<?php echo esc_attr( get_option( 'ddsp_button_hover_text_color', '#ffffff' ) ); ?>">
                                
                                <p class="ddsp-description">
                                    <?php esc_html_e( 'Color of the button text when hovered over, applied to search buttons, load more buttons, and other interactive elements.', 'dynamic-data-search' ); ?>
                                </p>
                            </td>
                        </tr>

                        <!-- Grid Background Color -->
                        <tr class="ddsp-color-row">
                            <th scope="row">
                                <label for="ddsp_grid_bg_color">
                                    <?php esc_html_e( 'Results Grid Background', 'dynamic-data-search' ); ?>
                                </label>
                            </th>
                            <td>
                                <input type="color" id="ddsp_grid_bg_color" name="ddsp_grid_bg_color"
                                    value="<?php echo esc_attr( get_option( 'ddsp_grid_bg_color', '#ffffff' ) ); ?>">
                                <p class="ddsp-description">
                                    <?php esc_html_e( 'Background color of the results grid or cards displayed in your data search output.', 'dynamic-data-search' ); ?>
                                </p>
                            </td>
                        </tr>

                        <!-- Font Color -->
                        <tr class="ddsp-color-row">
                            <th scope="row">
                                <label for="ddsp_font_color">
                                    <?php esc_html_e( 'Search Text & Content Color', 'dynamic-data-search' ); ?>
                                </label>
                            </th>
                            <td>
                                <input type="color" id="ddsp_font_color" name="ddsp_font_color"
                                    value="<?php echo esc_attr( get_option( 'ddsp_font_color', '#000000' ) ); ?>">
                                <p class="ddsp-description">
                                    <?php esc_html_e( 'Primary text color used for search titles, excerpts, and other content elements.', 'dynamic-data-search' ); ?>
                                </p>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        <?php submit_button('Save Settings', 'ddsp-save-settings'); ?>
    </form>
</div>